@extends('admin.layouts.main')

@section('title', 'Import natijasi — '.$exam->title)

@push('admin_styles')
  <link rel="stylesheet" href="{{ app_public_asset('temp/css/exam-rich-text.css') }}?v={{ app_asset_version('temp/css/exam-rich-text.css') }}">
  <link rel="stylesheet" href="{{ app_public_asset('temp/css/exam-import.css') }}?v={{ app_asset_version('temp/css/exam-import.css') }}">
@endpush

@section('page_scripts')
  <script src="{{ app_public_asset('temp/js/exam-import.js') }}?v={{ app_asset_version('temp/js/exam-import.js') }}" defer></script>
@endsection

@section('content')
  @include('exam-import.preview')
@endsection
