@extends('admin.layouts.main')

@push('admin_styles')
  <link rel="stylesheet" href="{{ app_public_asset('temp/css/exam-rich-text.css') }}?v={{ app_asset_version('temp/css/exam-rich-text.css') }}">
  <link rel="stylesheet" href="{{ app_public_asset('temp/css/exam-import.css') }}?v={{ app_asset_version('temp/css/exam-import.css') }}">
@endpush

@section('content')
@php
  $qCount = $totalQuestionCount ?? $questions->count();
  $need = $exam->required_questions;
  $ready = $exam->is_active;
  $pointsOk = ($pointsSum ?? 0) === (int) $exam->total_points;
@endphp
<div class="row">
  <div class="col-lg-12">
    <div class="card-style mb-30">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <div>
          <h6 class="mb-5">2-bosqich — savollar: {{ $exam->title }}</h6>
          <p style="margin:0;font-size:13px;color:#64748b;">
            Qo‘shilgan: <strong>{{ $qCount }}</strong> / {{ $need }} ·
            Ballar yig‘indisi: <strong>{{ $pointsSum }}</strong> / {{ $exam->total_points }}
            @if($qCount >= $need && ! $pointsOk)
              <span style="color:#b91c1c;font-weight:600;"> — Yig‘indi umumiy ballga teng emas, imtihon faol bo‘lmaydi</span>
            @elseif($ready)
              <span style="color:#16a34a;font-weight:600;"> — Imtihon faol</span>
            @else
              <span style="color:#ca8a04;font-weight:600;"> — Yana {{ max(0, $need - $qCount) }} ta savol kerak</span>
            @endif
          </p>
        </div>
        <div class="exam-import__actions">
          <a href="{{ route('admin.exams.import.create', $exam) }}" class="main-btn light-btn btn-hover">
            <i class="lni lni-upload" aria-hidden="true"></i> Fayldan import
          </a>
          @if(! $exam->isQuestionQuotaFilled())
            <a href="{{ route('admin.exams.questions.create', $exam) }}" class="main-btn primary-btn btn-hover">Savol qo'shish</a>
          @else
            <span class="text-sm" style="color:#64748b;">Reja bo‘yicha savollar to‘ldi.</span>
          @endif
        </div>
      </div>

      @if(count($variantStats) > 1 || ($variantStats[0]['variant'] ?? null) !== null)
        <ul class="ei-stats ei-mt-12">
          @foreach($variantStats as $stat)
            <li class="{{ $stat['count'] >= $need && $stat['points'] === (int) $exam->total_points ? 'is-ok' : 'is-bad' }}">
              <span>{{ $stat['variant'] }}-variant</span>
              <strong>{{ $stat['count'] }} / {{ $need }} ta · {{ $stat['points'] }} / {{ (int) $exam->total_points }} ball</strong>
            </li>
          @endforeach
        </ul>
      @endif

      @include('admin.partials.search-bar', [
        'placeholder' => 'Savol matni bo‘yicha...',
        'action' => route('admin.exams.questions.index', $exam),
      ])

      @forelse($questions as $question)
        <div style="border:1px solid #e5e7eb; border-radius:10px; padding:12px; margin-top:12px;">
          <span style="font-size:12px;font-weight:700;color:#1565c0;">{{ (int) $question->points }} ball</span>
          @if($question->variant)
            <span class="ei-chip ei-chip--primary">{{ $question->variant }}-variant</span>
          @endif
          <div class="exam-admin-preview">{!! \App\Support\ExamRichText::render($question->body) !!}</div>
          @if($question->image_url)
            <img src="{{ $question->image_url }}" alt="Savol rasmi" class="exam-admin-image" loading="lazy">
          @endif
          @if($question->isTextType())
            <div style="margin-top:12px; padding:12px; border-radius:10px; background:#f8fafc; border:1px solid #e2e8f0;">
              <p style="margin:0 0 6px; font-size:12px; font-weight:800; color:#b45309;">Matnli savol</p>
              <p style="margin:0; font-size:13px; color:#475569;"><strong>Namunaviy javob:</strong></p>
              <div style="margin-top:6px; white-space:pre-wrap;">{{ $question->model_answer ?: "Namunaviy javob kiritilmagan." }}</div>
            </div>
          @else
            <ul style="margin:10px 0 0 18px;">
              @foreach($question->options as $option)
                <li>
                  <strong>{{ $option->label }}.</strong> {!! \App\Support\ExamRichText::render($option->body) !!}
                  @if($option->is_correct) <b>(to'g'ri)</b> @endif
                </li>
              @endforeach
            </ul>
          @endif
          <div style="display:flex; gap:8px; margin-top:10px;">
            <a href="{{ route('admin.exams.questions.edit', [$exam, $question]) }}" class="main-btn warning-btn btn-hover btn-sm">Tahrirlash</a>
            <form method="POST" action="{{ route('admin.exams.questions.destroy', [$exam, $question]) }}">
              @csrf @method('DELETE')
              <button type="submit" class="main-btn danger-btn btn-hover btn-sm">O'chirish</button>
            </form>
          </div>
        </div>
      @empty
        <p class="mt-20">Savollar hali qo'shilmagan.</p>
      @endforelse
      @if($questions->hasPages())
        <div class="p-3">
          {{ $questions->links() }}
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
