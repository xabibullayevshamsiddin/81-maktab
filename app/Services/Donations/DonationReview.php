<?php

namespace App\Services\Donations;

use App\Models\DonationRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DonationReview
{
    public function decide(DonationRequest $submission, User $reviewer, array $data): DonationRequest
    {
        abort_unless($reviewer->isAdmin(), 403);
        abort_if($submission->user_id === $reviewer->id, 403, 'O‘z arizangizni ko‘rib chiqa olmaysiz.');

        try {
            return DB::transaction(function () use ($submission, $reviewer, $data) {
                // All donation mutations lock the user first, then the request, in this order.
                $user = User::whereKey($submission->user_id)->lockForUpdate()->firstOrFail();
                $submission = DonationRequest::whereKey($submission->id)->lockForUpdate()->firstOrFail();
                if ($submission->status !== DonationRequest::PENDING) {
                    throw ValidationException::withMessages(['decision' => 'Bu ariza allaqachon ko‘rib chiqilgan.']);
                }
                if ($submission->ai_status !== 'completed' || ! $submission->ai_result) {
                    throw ValidationException::withMessages(['ai' => 'Admin qaroridan oldin AI tahlili yakunlanishi kerak. Tahlilni qayta ishga tushiring.']);
                }

                $values = [
                    'status' => $data['decision'] === 'approve' ? DonationRequest::APPROVED : DonationRequest::REJECTED,
                    'pending_user_id' => null,
                    'reviewed_by' => $reviewer->id,
                    'reviewed_at' => now(),
                    'review_note' => $data['review_note'] ?? null,
                ];

                if ($data['decision'] === 'approve') {
                    app(DonationCheckout::class)->ensureRankAllowed($user, $submission->rank);
                    if ((int) $data['confirmed_amount'] !== $submission->amount) {
                        throw ValidationException::withMessages(['confirmed_amount' => 'Bankdagi summa ariza summasiga teng bo‘lishi kerak.']);
                    }
                    $reference = trim($data['verified_reference']);
                    $hash = DonationRequest::referenceHash($reference);
                    if (! $hash || DonationRequest::where('verified_reference_hash', $hash)->exists()) {
                        throw ValidationException::withMessages(['verified_reference' => 'Bu bank operatsiyasi avval tasdiqlangan yoki raqami noto‘g‘ri.']);
                    }
                    $paidAt = Carbon::parse($data['paid_at'], 'Asia/Tashkent')->setTimezone(config('app.timezone'));
                    if ($paidAt->isAfter(now()->addMinutes(5))) {
                        throw ValidationException::withMessages(['paid_at' => 'To‘lov vaqti kelajakda bo‘lishi mumkin emas.']);
                    }
                    $sameRank = $user->isDonor() && $user->donation_rank === $submission->rank;
                    $donation = $user->activateDonationRank(
                        $submission->rank, $submission->amount, 'bank_receipt',
                        'receipt:'.$submission->id, $submission->duration_days, false, $sameRank
                    );
                    $donation->update([
                        'paid_at' => $paidAt,
                        'meta' => ['request_id' => $submission->id, 'reviewed_by' => $reviewer->id, 'duration' => $submission->duration],
                    ]);
                    $values += [
                        'paid_at' => $paidAt,
                        'verified_reference' => $reference,
                        'verified_reference_hash' => $hash,
                        'donation_id' => $donation->id,
                    ];
                }

                $submission->update($values);

                return $submission;
            }, 3);
        } catch (QueryException $e) {
            if (in_array((string) $e->getCode(), ['23000', '23505'], true)) {
                throw ValidationException::withMessages(['verified_reference' => 'Bu bank operatsiyasi avval ishlatilgan. Arizani yangilang.']);
            }
            throw $e;
        }
    }
}
