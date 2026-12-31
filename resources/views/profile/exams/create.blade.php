<x-layouts.main :title="__('public.profile_exams.page_title')">
@push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/profile-exams.css') }}?v={{ app_asset_version('temp/css/profile-exams.css') }}">
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/exam-import.css') }}?v={{ app_asset_version('temp/css/exam-import.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" crossorigin="anonymous">
@endpush
@push('page_scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js" crossorigin="anonymous"></script>
    <script src="{{ app_public_asset('temp/js/exam-available-from-picker.js') }}?v={{ app_asset_version('temp/js/exam-available-from-picker.js') }}"></script>
@endpush
<div class="container exam-public-container"><div class="row"><div class="col-12">
<div class="row">
  <div class="col-lg-12">
    <div class="exam-public-card mb-30">
      <h6 class="mb-10">{{ __('cabinet.exams.create_title') }}</h6>
      <p class="exam-create-lead mb-24">{!! __('cabinet.exams.create_lead') !!}</p>
      <form method="POST" action="{{ route('profile.exams.store') }}" enctype="multipart/form-data">
        @csrf
        @include('profile.exams.partials.form', ['exam' => null])
      </form>
    </div>
  </div>
</div>
</div></div></div>
</x-loyouts.main>
