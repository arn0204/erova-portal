@php
    $error_bag = $error_bag ?? $errors->getBag($name);
@endphp
@if($error_bag->count() > 0)
    <x-alert type="error">
        @if($error_bag->count() == 1)
            <p class="mb-0">{{ $error_bag->first() }}</p>
        @else
            <ul class="mb-0">
                @foreach ($error_bag->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </x-alert>
@endif
