<x-layouts.main :title="__('cabinet.preview.title') . ' — ' . $exam->title">
  @push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/profile-exams.css') }}?v={{ app_asset_version('temp/css/profile-exams.css') }}">
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/exam-rich-text.css') }}?v={{ app_asset_version('temp/css/exam-rich-text.css') }}">
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/exam-import.css') }}?v={{ app_asset_version('temp/css/exam-import.css') }}">
  @endpush
  @push('page_scripts')
    <script src="{{ app_public_asset('temp/js/exam-import.js') }}?v={{ app_asset_version('temp/js/exam-import.js') }}" defer></script>
  @endpush

  <main class="container">
    @include('exam-import.preview')
  </main>
</x-layouts.main>
