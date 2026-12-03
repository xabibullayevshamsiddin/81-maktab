<?php

namespace App\Services\Donations;

use App\Models\Donation;
use App\Models\DonationRequest;
use App\Models\User;
use App\Services\TelegramNotifier;

/**
 * Donat cheklari bo'yicha Telegram xabarlari: adminlarga yangi chek, foydalanuvchiga qaror.
 */
class DonationTelegram
{
    public function __construct(private readonly TelegramNotifier $notifier)
    {
    }

    /** Foydalanuvchi chek yubordi (AI tahlilidan keyin chaqiriladi). */
    public function submitted(DonationRequest $submission): void
    {
        $submission->refresh()->loadMissing('user');
        $user = $submission->user;
        $e = [TelegramNotifier::class, 'e'];

        $lines = [
            '🧾 <b>Yangi donat cheki</b>',
            '',
            '👤 <b>Foydalanuvchi:</b> '.$e($user?->name ?? '—'),
            '📞 <b>Telefon:</b> '.$e($user?->phone ?: 'ko\'rsatilmagan'),
            '💎 <b>Daraja:</b> '.$e($this->rankLabel($submission->rank)).' · '.(int) $submission->duration_days.' kun',
            '💰 <b>Summa:</b> '.TelegramNotifier::money((int) $submission->amount),
            '🤖 <b>AI tahlili:</b> '.$this->aiLine($submission),
            '',
            'Bank ilovasida to\'lovni tekshirib, saytda tasdiqlang yoki rad eting.',
        ];

        $this->notifier->admins(implode("\n", $lines), [
            'Arizani ochish' => route('admin.donation-requests.show', $submission),
        ]);

        $this->notifier->user($user, implode("\n", [
            '🧾 <b>Chekingiz qabul qilindi</b>',
            '',
            '💎 '.$e($this->rankLabel($submission->rank)).' · '.(int) $submission->duration_days.' kun · '.TelegramNotifier::money((int) $submission->amount),
            '',
            'Admin to\'lovni tekshirgach, natija shu yerga keladi.',
        ]), [
            'Arizam holati' => route('donation.requests.show', $submission),
        ]);
    }

    /** Admin chekni tasdiqladi yoki rad etdi. */
    public function decided(DonationRequest $submission, User $reviewer): void
    {
        $submission->refresh()->loadMissing('user');
        $user = $submission->user;
        $e = [TelegramNotifier::class, 'e'];
        $rank = $this->rankLabel($submission->rank);
        $approved = $submission->status === DonationRequest::APPROVED;

        if ($approved) {
            $expires = $user?->fresh()?->donation_rank_expires_at;
            $userText = implode("\n", array_filter([
                '🎉 <b>Donatingiz tasdiqlandi!</b>',
                '',
                '💎 <b>Daraja:</b> '.$e($rank),
                '💰 <b>Summa:</b> '.TelegramNotifier::money((int) $submission->amount),
                $expires ? '⏳ <b>Amal qiladi:</b> '.$expires->timezone('Asia/Tashkent')->format('d.m.Y H:i').' gacha' : null,
                '',
                'Qo\'llab-quvvatlaganingiz uchun rahmat! Yangi imkoniyatlar profilingizda faollashdi.',
            ], fn ($line) => $line !== null));
            $buttons = ['Profilim' => route('profile.show')];
        } else {
            $userText = implode("\n", [
                '❌ <b>Donat arizangiz rad etildi</b>',
                '',
                '💎 '.$e($rank).' · '.TelegramNotifier::money((int) $submission->amount),
                '📝 <b>Sabab:</b> '.$e($submission->review_note ?: 'ko\'rsatilmagan'),
                '',
                'Savol bo\'lsa, saytdagi «Aloqa» bo\'limi orqali yozing.',
            ]);
            $buttons = ['Arizani ko\'rish' => route('donation.requests.show', $submission)];
        }

        $this->notifier->user($user, $userText, $buttons);

        // Boshqa adminlar shu arizani qayta ochib o'tirmasligi uchun.
        $this->notifier->admins(
            ($approved ? '✅' : '❌').' <b>'.$e($reviewer->name).'</b> donat arizasini '.($approved ? 'tasdiqladi' : 'rad etdi')
                ."\n👤 ".$e($user?->name ?? '—').' · '.$e($rank).' · '.TelegramNotifier::money((int) $submission->amount),
            ['Arizani ochish' => route('admin.donation-requests.show', $submission)],
            $reviewer->id,
        );
    }

    private function rankLabel(?string $rank): string
    {
        return Donation::configForRank($rank)['label'] ?? (string) $rank;
    }

    private function aiLine(DonationRequest $submission): string
    {
        if ($submission->ai_status !== 'completed') {
            return 'bajarilmadi — saytda qayta ishga tushiring';
        }

        $score = (int) ($submission->risk_score ?? 0);
        $level = $score >= 60 ? '🔴 yuqori xavf' : ($score >= 30 ? '🟡 o\'rtacha xavf' : '🟢 past xavf');

        return "{$level} ({$score}/100)";
    }
}
