@props([
    'action',
    'confirm' => '',
    'confirmTitle' => '¿Está seguro?',
    'confirmVariant' => 'warning',
    'confirmConfirm' => null,
    'buttonClass' => '',
    'title' => null,
])

<form
    method="POST"
    action="{{ $action }}"
    data-confirm="{{ $confirm }}"
    data-confirm-title="{{ $confirmTitle }}"
    data-confirm-variant="{{ $confirmVariant }}"
    @if ($confirmConfirm) data-confirm-confirm="{{ $confirmConfirm }}" @endif
    class="inline-flex"
>
    @csrf
    <button
        type="submit"
        class="{{ $buttonClass }} cursor-pointer"
        @if ($title) title="{{ $title }}" @endif
    >
        {{ $slot }}
    </button>
</form>
