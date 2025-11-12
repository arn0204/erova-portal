@if(session('status'))
    <x-alert type="success">
        @if(($fortify_message = \App\Enums\Fortify\Messages::fromFortify(session('status'))) !== null)
            <p class="mb-0">{{ $fortify_message->message() }}</p>
        @else
            <p class="mb-0">{{ session('status') }}</p>
        @endif
    </x-alert>
@endif

@if(session('success') || session('success_raw'))
    <x-alert type="success">
        <p class="mb-0">{{ session('success') }}</p>
    </x-alert>
@endif

@if(isset($errors))
    @include('partials.error-bag', ['error_bag' => $errors])
@endif
