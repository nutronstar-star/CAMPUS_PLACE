@if (session('success'))
    <div class="alert alert--success" role="status">
        <x-icon name="check-circle" />
        <div><strong>Success.</strong> {{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="alert alert--error" role="alert">
        <x-icon name="alert" />
        <div><strong>Something went wrong.</strong> {{ session('error') }}</div>
    </div>
@endif

@if (session('status'))
    <div class="alert alert--info" role="status">
        <x-icon name="info" />
        <div>{{ session('status') }}</div>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert--error" role="alert">
        <x-icon name="alert" />
        <div>
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
