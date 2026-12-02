@if(session('success'))
    <p class="dr-alert dr-alert-success" role="status">{{ session('success') }}</p>
@endif
@if(session('error'))
    <p class="dr-alert dr-alert-error" role="alert">{{ session('error') }}</p>
@endif
@if($errors->any())
    <div class="dr-alert dr-alert-error" role="alert" tabindex="-1" data-form-errors>
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
@endif
