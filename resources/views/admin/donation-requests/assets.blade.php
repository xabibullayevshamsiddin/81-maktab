@push('admin_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/donation-receipts.css') }}?v={{ app_asset_version('temp/css/donation-receipts.css') }}">
@endpush
@push('admin_page_scripts')
    <script src="{{ app_public_asset('temp/js/donation-receipts.js') }}?v={{ app_asset_version('temp/js/donation-receipts.js') }}" defer></script>
@endpush
