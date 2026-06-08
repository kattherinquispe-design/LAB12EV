@if ($errors->any())
    <div class="alert alert-danger gallery-alert mb-4">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Por favor corrija los siguientes errores:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
