@extends('admin.layouts.main')

@section('title', 'Yangi imtihon | Admin Panel')

@push('admin_styles')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" crossorigin="anonymous">
  <link rel="stylesheet" href="{{ app_public_asset('temp/css/profile-exams.css') }}?v={{ app_asset_version('temp/css/profile-exams.css') }}">
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/exam-import.css') }}?v={{ app_asset_version('temp/css/exam-import.css') }}">
@endpush

@section('page_scripts')
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js" crossorigin="anonymous"></script>
  <script src="{{ app_public_asset('temp/js/exam-available-from-picker.js') }}?v={{ app_asset_version('temp/js/exam-available-from-picker.js') }}"></script>
@endsection

@section('content')
<div class="row">
  <div class="col-lg-12">
    <div class="card-style mb-30">
      <h6 class="mb-20">Yangi imtihon — 1-bosqich (reja)</h6>
      <form method="POST" action="{{ route('admin.exams.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.exams.partials.form', ['exam' => null])
      </form>
    </div>
  </div>
</div>
@endsection

