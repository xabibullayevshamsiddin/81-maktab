<?php

namespace App\Http\Controllers;

use App\Models\DonationRequest;
use App\Services\Donations\DonationReview;
use App\Services\Donations\ReceiptAnalyzer;
use Illuminate\Http\Request;

class AdminDonationRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['pending', 'approved', 'rejected', 'all'], true)
            ? $request->query('status') : 'pending';
        $submissions = DonationRequest::summary()->with('user:id,name')
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()->paginate(20)->withQueryString();
        $pendingCount = DonationRequest::where('status', DonationRequest::PENDING)->count();

        return view('admin.donation-requests.index', compact('submissions', 'status', 'pendingCount'));
    }

    public function show(DonationRequest $submission, ReceiptAnalyzer $analyzer)
    {
        $submission->load(['user', 'reviewer', 'donation']);
        $aiEnabled = $analyzer->enabled();
        $history = DonationRequest::summary()->where('user_id', $submission->user_id)
            ->where('id', '!=', $submission->id)->latest()->limit(5)->get();

        return view('admin.donation-requests.show', compact('submission', 'aiEnabled', 'history'));
    }

    public function analyze(DonationRequest $submission, ReceiptAnalyzer $analyzer)
    {
        $success = $analyzer->analyze($submission);

        return back()->with($success ? 'success' : 'error', $success
            ? 'Chek tahlil qilindi. Yakuniy qarordan oldin bank tushumini tekshiring.'
            : 'AI chekni tahlil qila olmadi. Ariza saqlandi; qaror berishdan oldin tahlilni qayta ishga tushiring.');
    }

    public function review(Request $request, DonationRequest $submission, DonationReview $review)
    {
        $data = $request->validate([
            'decision' => 'required|in:approve,reject',
            'review_note' => 'required_if:decision,reject|nullable|string|min:5|max:2000',
            'bank_confirmed' => 'exclude_unless:decision,approve|required|accepted',
            'confirmed_amount' => 'exclude_unless:decision,approve|required|integer|min:1',
            'verified_reference' => 'exclude_unless:decision,approve|required|string|min:4|max:120|regex:/[\pL\pN]{4}/u',
            'paid_at' => 'exclude_unless:decision,approve|required|date_format:Y-m-d\TH:i',
        ]);
        $decided = $review->decide($submission, $request->user(), $data);
        app(\App\Services\Donations\DonationTelegram::class)->decided($decided, $request->user());

        return redirect()->route('admin.donation-requests.show', $submission)
            ->with('success', $data['decision'] === 'approve' ? 'To‘lov tasdiqlandi va donor huquqi berildi.' : 'Ariza rad etildi. Sabab foydalanuvchiga ko‘rinadi.');
    }
}
