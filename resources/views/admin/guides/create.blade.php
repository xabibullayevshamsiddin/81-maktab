@extends('admin.layouts.main')

@section('title', "Yangi qo'llanma | Admin Panel")

@push('admin_styles')
  @include('admin.guides.partials.styles')
@endpush

@section('content')
<section class="table-components ga-page">
  <div class="container-fluid">
    <div class="title-wrapper pt-30">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="title"><h2>Yangi qo'llanma</h2></div>
        </div>
        <div class="col-md-6">
          <div class="breadcrumb-wrapper">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.guides.index') }}">Qo'llanmalar</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $guide->exists ? \Illuminate\Support\Str::limit($guide->title, 40) : "Yangi" }}</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    @include('admin.guides.partials.form', ['action' => route('admin.guides.store')])
  </div>
</section>
@endsection

@push('admin_page_scripts')
  <script src="{{ app_public_asset('temp/js/admin-guides.js') }}?v={{ app_asset_version('temp/js/admin-guides.js') }}" defer></script>
@endpush
