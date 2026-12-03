<?php

namespace App\Http\Controllers;

use App\Models\DonationRequest;
use App\Models\User;
use App\Services\Donations\DonationCheckout;
use App\Services\Donations\DonationTelegram;
use App\Services\Donations\ReceiptAnalyzer;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DonationRequestController extends Controller
{
    public function index(Request $request)
    {
        $submissions = DonationRequest::summary()->where('user_id', $request->user()->id)->latest()->paginate(15);

        return view('donation.requests', compact('submissions'));
    }

    public function store(Request $request, DonationCheckout $checkout, ReceiptAnalyzer $analyzer)
    {
        $data = $request->validate([
            'quote' => 'required|string|max:8192',
            'receipt' => 'required|file|mimetypes:image/jpeg,image/png,image/webp,application/pdf|max:'.config('donations.receipt_max_kb'),
        ]);
        $quote = $checkout->readQuote($request->user(), $data['quote']);
        $file = $request->file('receipt');
        $bytes = file_get_contents($file->getRealPath());
        $hash = hash('sha256', $bytes);
        if (DonationRequest::where('receipt_hash', $hash)->exists()) {
            throw ValidationException::withMessages(['receipt' => __('donations.duplicate_receipt')]);
        }

        try {
            $submission = DB::transaction(function () use ($request, $checkout, $quote, $file, $bytes, $hash) {
                $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
                $checkout->ensureRankAllowed($user, $quote['rank']);
                if (DonationRequest::where('pending_user_id', $user->id)->exists()) {
                    throw ValidationException::withMessages(['receipt' => __('donations.pending_exists')]);
                }
                $destination = $quote['destination'];
                unset($destination['card']);

                return DonationRequest::create([
                    'user_id' => $user->id, 'pending_user_id' => $user->id,
                    'rank' => $quote['rank'], 'duration' => $quote['duration'],
                    'duration_days' => $quote['duration_days'], 'amount' => $quote['amount'],
                    'destination' => $destination, 'receipt_hash' => $hash,
                    'receipt_content' => base64_encode($bytes), 'receipt_mime' => $file->getMimeType(),
                    'receipt_size' => strlen($bytes),
                    'ai_status' => 'ready',
                ]);
            }, 3);
        } catch (QueryException $e) {
            if (in_array((string) $e->getCode(), ['23000', '23505'], true)) {
                throw ValidationException::withMessages(['receipt' => __('donations.duplicate_or_pending')]);
            }
            throw $e;
        }

        // Persist first: an AI outage must not lose a receipt for an already-paid transfer.
        // Analysis runs before returning to the user, without holding database locks.
        try {
            $analyzer->analyze($submission);
        } catch (ValidationException $e) {
            // An admin may have already claimed the same request for analysis.
        }

        app(DonationTelegram::class)->submitted($submission);

        return redirect()->route('donation.requests.show', $submission)->with('success', __('donations.submitted'));
    }

    public function show(Request $request, DonationRequest $submission)
    {
        abort_unless($submission->user_id === $request->user()->id, 404);
        $submission->load('donation');

        return view('donation.request', compact('submission'));
    }

    public function receipt(Request $request, DonationRequest $submission)
    {
        abort_unless($submission->user_id === $request->user()->id || $request->user()->isAdmin(), 404);
        $extension = match ($submission->receipt_mime) {
            'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf',
            default => abort(404),
        };
        $bytes = base64_decode($submission->receipt_content, true);
        abort_if($bytes === false, 404);

        return response($bytes, 200, [
            'Content-Type' => $submission->receipt_mime,
            // PDFs are downloaded: embedded scripts/links never run in the application's origin.
            'Content-Disposition' => ($extension === 'pdf' || $request->boolean('download') ? 'attachment' : 'inline').'; filename="receipt-'.$submission->id.'.'.$extension.'"',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
            'Referrer-Policy' => 'no-referrer',
            'X-Robots-Tag' => 'noindex, nofollow, noarchive',
        ]);
    }
}
