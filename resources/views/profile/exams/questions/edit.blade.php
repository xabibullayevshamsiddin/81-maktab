<x-layouts.main :title="__('public.profile_exams.page_title')">
@push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/profile-exams.css') }}?v={{ app_asset_version('temp/css/profile-exams.css') }}">
@endpush
<div class="container exam-public-container"><div class="row"><div class="col-12">
<div class="row">
  <div class="col-lg-12">
    <div class="exam-public-card mb-30">
      <h6 class="mb-20">{{ __('cabinet.questions.edit_title') }}: {{ $exam->title }}</h6>
      <form method="POST" action="{{ route('profile.exams.questions.update', [$exam, $question]) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('profile.exams.questions.partials.form', ['question' => $question])
      </form>
    </div>
  </div>
</div>
</div></div></div>
</x-loyouts.main>
