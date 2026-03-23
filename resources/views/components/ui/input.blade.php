@props(['label' => null, 'error' => null, 'name', 'type' => 'text'])

<div class="space-y-1">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        {{ $attributes->merge([
            'class' => 'w-full px-4 py-2.5 border ' . ($error ? 'border-red-400 bg-red-50' : 'border-gray-300') . '
                        rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500
                        focus:border-transparent transition-colors'
        ]) }}
    >

    @if($error)
        <p class="text-xs text-red-600">{{ $error }}</p>
    @endif
</div>
