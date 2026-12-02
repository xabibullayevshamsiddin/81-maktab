<?php

namespace App\Services\Donations;

use App\Models\Donation;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

class DonationCheckout
{
    public function destination(): ?array
    {
        $card = preg_replace('/\D/', '', SiteSetting::get('donation_payment_card', '') ?? '');
        $holder = trim(SiteSetting::get('donation_payment_holder', '') ?? '');
        $bank = trim(SiteSetting::get('donation_payment_bank', '') ?? '');

        if (SiteSetting::get('donation_payments_enabled', '0') !== '1'
            || strlen($card) !== 16 || $holder === '' || $bank === '') {
            return null;
        }

        return ['card' => $card, 'last4' => substr($card, -4), 'holder' => $holder, 'bank' => $bank];
    }

    public function ensureRankAllowed(User $user, string $rank): void
    {
        $current = $user->isDonor() ? Donation::configForRank($user->donation_rank) : null;
        if ($current && $current['priority'] > Donation::configForRank($rank)['priority']) {
            throw ValidationException::withMessages(['rank' => __('donations.lower_rank')]);
        }
    }

    public function quote(User $user, string $rank, string $duration, array $destination): string
    {
        return Crypt::encryptString(json_encode([
            'user_id' => $user->id,
            'rank' => $rank,
            'duration' => $duration,
            'duration_days' => Donation::DURATIONS()[$duration]['days'],
            'amount' => Donation::priceForDuration($rank, $duration),
            'destination' => $destination,
            'expires_at' => now()->addHours(config('donations.quote_hours'))->timestamp,
        ], JSON_THROW_ON_ERROR));
    }

    public function readQuote(User $user, string $token): array
    {
        try {
            $quote = json_decode(Crypt::decryptString($token), true, 512, JSON_THROW_ON_ERROR);
            if (! is_array($quote) || ($quote['user_id'] ?? null) !== $user->id
                || ($quote['expires_at'] ?? 0) < now()->timestamp
                || ! in_array($quote['rank'] ?? '', Donation::ALL_RANKS, true)
                || ! isset(Donation::DURATIONS()[$quote['duration'] ?? ''])
                || ($quote['amount'] ?? 0) < 1) {
                throw new \RuntimeException('Invalid quote');
            }
        } catch (\Throwable $e) {
            throw ValidationException::withMessages(['quote' => __('donations.invalid_quote')]);
        }

        // Existing, signed quotes retain their price and payee even if settings change after payment.
        return $quote;
    }
}
