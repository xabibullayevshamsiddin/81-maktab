@extends('admin.layouts.main')
@section('content')
@include('admin.donation-requests.assets')
<main class="dr-admin">
    <div class="dr-topline"><a class="dr-text-link" href="{{ route('admin.donation-requests.index') }}">← Donat cheklari</a><span class="dr-status dr-status-{{ $submission->status }}">{{ __('donations.'.$submission->status) }}</span></div>
    <header class="dr-heading"><h1>Ariza #{{ $submission->id }}</h1><p>{{ $submission->user->name }} · {{ $submission->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }} (UTC+5)</p></header>
    @include('donation.partials.messages')
    <div class="dr-admin-grid">
        <div class="dr-stack">
            <section class="dr-panel">
                <h2>Ariza va kutilayotgan to‘lov</h2>
                <dl class="dr-facts">
                    <div><dt>Tarif</dt><dd>{{ \App\Models\Donation::configForRank($submission->rank)['label'] }} · {{ $submission->duration_days }} kun</dd></div>
                    <div><dt>To‘lanishi kerak</dt><dd>{{ number_format($submission->amount, 0, '.', ' ') }} UZS</dd></div>
                    <div><dt>Kutilayotgan oluvchi</dt><dd>{{ $submission->destination['holder'] }}</dd></div>
                    <div><dt>Karta / bank</dt><dd>•••• {{ $submission->destination['last4'] }} · {{ $submission->destination['bank'] }}</dd></div>
                    <div><dt>Foydalanuvchi</dt><dd>#{{ $submission->user_id }} · {{ $submission->user->email }}</dd></div>
                    <div><dt>Joriy donor holati</dt><dd>{{ $submission->user->isDonor() ? $submission->user->donorRankLabel() : 'Faol emas' }}</dd></div>
                </dl>
            </section>
            <section class="dr-panel">
                <div class="dr-section-heading"><span class="dr-step-number"><i class="mdi mdi-file-document-outline" aria-hidden="true"></i></span><h2>Asl chek</h2></div>
                <p class="dr-muted dr-small">Chek maxfiy. Keraksiz nusxalarini tarqatmang.</p>
                @if($submission->receipt_mime === 'application/pdf')
                    <div class="dr-empty"><i class="mdi mdi-file-pdf-box" aria-hidden="true"></i><p>PDF · {{ number_format($submission->receipt_size / 1024, 0) }} KB</p></div>
                @else
                    <a href="{{ route('donation.requests.receipt', $submission) }}" target="_blank" rel="noopener"><img class="dr-receipt-image" src="{{ route('donation.requests.receipt', $submission) }}" alt="Ariza #{{ $submission->id }} uchun to‘lov cheki"></a>
                @endif
                <a class="dr-button dr-button-secondary" href="{{ route('donation.requests.receipt', ['submission' => $submission, 'download' => 1]) }}">Chekni yuklab olish</a>
            </section>
            @if($history->isNotEmpty())
                <section class="dr-panel"><h2>Avvalgi arizalar</h2><dl class="dr-facts">
                    @foreach($history as $previous)<div><dt><a class="dr-text-link" href="{{ route('admin.donation-requests.show', $previous) }}">#{{ $previous->id }} · {{ $previous->created_at->format('d.m.Y') }}</a></dt><dd>{{ number_format($previous->amount, 0, '.', ' ') }} UZS · {{ __('donations.'.$previous->status) }}</dd></div>@endforeach
                </dl></section>
            @endif
        </div>
        <div class="dr-stack">
            <section class="dr-panel" aria-labelledby="ai-title">
                <div class="dr-section-heading"><span class="dr-step-number">AI</span><h2 id="ai-title">Chek tahlili</h2></div>
                <p class="dr-muted dr-small">AI faqat chekda ko‘rsatilgan ma’lumotlarni o‘qiydi. Karta egasini bank orqali aniqlamaydi va tushumni tasdiqlamaydi. Ko‘rsatkich firibgarlik ehtimoli yoki xavfsizlik kafolati emas.</p>
                @if($submission->ai_status === 'completed' && $submission->ai_result)
                    @php $result = $submission->ai_result; @endphp
                    <div class="dr-risk"><strong>{{ $submission->risk_score }}<small class="dr-muted">/100</small></strong><div><b>Tekshiruv xavfi</b><br><span class="dr-muted dr-small">{{ $submission->risk_score >= 60 ? 'Yuqori — bank bilan sinchiklab solishtiring' : ($submission->risk_score >= 25 ? 'E’tibor talab qiladi' : 'Aniqlangan nomuvofiqlik kam') }}</span></div></div>
                    <p class="dr-muted dr-small">Qoidalarga asoslangan baho: summa va karta nomuvofiqligi — 60 ball, takroriy operatsiya — 90, qolgan o‘qilmagan yoki shubhali maydonlar — 10–80 ball. Jami 100 bilan cheklanadi.</p>
                    <dl class="dr-facts">
                        <div><dt>Chekdagi summa</dt><dd>{{ $result['amount'] !== null ? number_format($result['amount'], 2, '.', ' ') : 'O‘qilmadi' }} {{ $result['currency'] ?? '' }}</dd></div>
                        <div><dt>Chekdagi oluvchi</dt><dd>{{ $result['recipient_name'] ?? 'O‘qilmadi' }}</dd></div>
                        <div><dt>Chekdagi karta</dt><dd>{{ $result['recipient_card_last4'] ? '•••• '.$result['recipient_card_last4'] : 'O‘qilmadi' }}</dd></div>
                        <div><dt>Chekdagi vaqt</dt><dd>{{ $result['paid_at'] ? \Carbon\Carbon::parse($result['paid_at'], 'Asia/Tashkent')->timezone('Asia/Tashkent')->format('d.m.Y H:i').' (UTC+5)' : 'O‘qilmadi' }}</dd></div>
                        <div><dt>Operatsiya raqami</dt><dd>{{ $result['transaction_reference'] ?? 'O‘qilmadi' }}</dd></div>
                        <div><dt>Chekdagi holat</dt><dd>{{ ['success' => 'Muvaffaqiyatli deb yozilgan', 'pending' => 'Jarayonda', 'failed' => 'Muvaffaqiyatsiz', 'unknown' => 'Aniqlanmadi'][$result['transfer_status']] }}</dd></div>
                    </dl>
                    <ul class="dr-reasons">@foreach($submission->risk_reasons ?? [] as $reason)<li>{{ $reason }}</li>@endforeach</ul>
                    <p class="dr-muted dr-small">Tahlil: {{ $submission->ai_analyzed_at?->timezone('Asia/Tashkent')->format('d.m.Y H:i') }} (UTC+5). Keyingi arizalar paydo bo‘lsa, takroriy operatsiya tekshiruvi tasdiqlash vaqtida yana ishlaydi.</p>
                @elseif($submission->ai_status === 'failed')
                    <p class="dr-notice">AI javobi olinmadi yoki kerakli ma’lumotlar o‘qilmadi. Chek saqlangan. Qaror berish uchun tahlilni qayta ishga tushiring.</p>
                @elseif($submission->ai_status === 'analyzing')
                    <p class="dr-notice">Tahlil boshlangan. Natija uchun sahifani yangilang. Uzilib qolgan tahlilni 2 daqiqadan so‘ng qayta boshlash mumkin.</p>
                @else
                    <p class="dr-notice">Chek avval AI orqali tekshiriladi. Avtomatik tahlil uzilgan bo‘lsa, uni qayta ishga tushiring.</p>
                @endif
                @if($submission->status === 'pending')
                    @if($aiEnabled)
                        <form method="POST" action="{{ route('admin.donation-requests.analyze', $submission) }}" data-busy-form data-sending="Tahlil qilinmoqda…">
                            @csrf
                            <button type="submit" class="dr-button dr-button-secondary" @disabled($submission->ai_status === 'analyzing' && $submission->ai_started_at?->gt(now()->subMinutes(2)))>Qayta tahlil qilish</button>
                        </form>
                    @else
                        <p class="dr-muted dr-small">AI API sozlanmagan. Serverda AI kalitini sozlab, tahlilni qayta boshlash kerak. Ungacha qaror berib bo‘lmaydi.</p>
                    @endif
                @endif
            </section>
            <section class="dr-panel">
                <h2>Admin qarori</h2>
                @if($submission->status !== 'pending')
                    <dl class="dr-facts">
                        <div><dt>Qaror</dt><dd>{{ __('donations.'.$submission->status) }}</dd></div>
                        <div><dt>Tekshirgan</dt><dd>{{ $submission->reviewer?->name ?? 'O‘chirilgan admin' }}</dd></div>
                        <div><dt>Vaqt (UTC+5)</dt><dd>{{ $submission->reviewed_at?->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</dd></div>
                        @if($submission->paid_at)<div><dt>Bankdagi to‘lov vaqti</dt><dd>{{ $submission->paid_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</dd></div>@endif
                        @if($submission->verified_reference)<div><dt>Bank operatsiyasi</dt><dd>{{ $submission->verified_reference }}</dd></div>@endif
                    </dl>
                    @if($submission->review_note)<p class="dr-notice dr-preserve">{{ $submission->review_note }}</p>@endif
                @elseif($submission->user_id === auth()->id())
                    <p class="dr-notice">O‘z arizangizni tasdiqlash yoki rad etish mumkin emas. Boshqa admin ko‘rib chiqishi kerak.</p>
                @elseif($submission->ai_status !== 'completed' || !$submission->ai_result)
                    <p class="dr-notice" role="status">AI tekshiruvi tugashi kutilmoqda. Tahlil natijasi tayyor bo‘lgach, tasdiqlash va rad etish ochiladi.</p>
                @else
                    <p class="dr-notice">Bank ilovasidagi haqiqiy tushumni toping. Quyidagi maydonlarni bankdagi yozuvdan kiriting; AI natijasini tasdiq deb qabul qilmang.</p>
                    <form action="{{ route('admin.donation-requests.review', $submission) }}" method="POST" data-busy-form data-sending="Tasdiqlanmoqda…">
                        @csrf
                        <input type="hidden" name="decision" value="approve">
                        <div class="dr-field"><label class="dr-label" for="confirmed-amount">Bankdagi summa (UZS)</label><input id="confirmed-amount" class="dr-input" name="confirmed_amount" type="number" min="1" step="1" required value="{{ old('confirmed_amount') }}" placeholder="{{ $submission->amount }}"></div>
                        <div class="dr-field"><label class="dr-label" for="verified-reference">Bank operatsiyasi raqami / reference</label><input id="verified-reference" class="dr-input" name="verified_reference" required minlength="4" maxlength="120" autocomplete="off" value="{{ old('verified_reference') }}"></div>
                        <div class="dr-field"><label class="dr-label" for="paid-at">Bankdagi to‘lov vaqti (Toshkent, UTC+5)</label><input id="paid-at" class="dr-input" name="paid_at" type="datetime-local" required value="{{ old('paid_at') }}"></div>
                        <div class="dr-field"><label class="dr-label" for="approve-note">Foydalanuvchiga izoh (ixtiyoriy)</label><textarea id="approve-note" class="dr-input" name="review_note" maxlength="2000" minlength="5">{{ old('decision') === 'approve' ? old('review_note') : '' }}</textarea></div>
                        <label class="dr-checkbox"><input type="checkbox" name="bank_confirmed" value="1" required><span>Oluvchi, summa va operatsiyani bankdagi tushum bilan tekshirdim. To‘lov shu arizaga tegishli va avval ishlatilmagan.</span></label>
                        <button type="submit" class="dr-button dr-submit">Tasdiqlash va donor huquqini berish</button>
                    </form>
                    <details @if(old('decision') === 'reject') open @endif>
                        <summary>Arizani rad etish</summary>
                        <form action="{{ route('admin.donation-requests.review', $submission) }}" method="POST" data-busy-form data-sending="Saqlanmoqda…">
                            @csrf
                            <input type="hidden" name="decision" value="reject">
                            <div class="dr-field"><label class="dr-label" for="reject-note">Sabab — foydalanuvchiga ko‘rinadi</label><textarea id="reject-note" class="dr-input" name="review_note" required minlength="5" maxlength="2000" placeholder="Nima mos kelmadi va qanday chek yuborish kerakligini tushuntiring.">{{ old('decision') === 'reject' ? old('review_note') : '' }}</textarea></div>
                            <button type="submit" class="dr-button dr-button-danger">Sabab bilan rad etish</button>
                        </form>
                    </details>
                @endif
            </section>
        </div>
    </div>
</main>
@endsection
