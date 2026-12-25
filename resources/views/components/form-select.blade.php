@props([
    'name',
    'label',
    'options' => [],
    'selected' => '',
    'required' => false,
])

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @if($required) required @endif
        {{ $attributes->merge([
            'class' => 'block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 ' . ($errors->has($name) ? 'border-red-500' : 'border-gray-300')
        ]) }}
    >
        @foreach($options as $option)
            <option
                value="{{ $option }}"
                {{ old($name, $selected) === $option ? 'selected' : '' }}
            >
                {{ $option }}
            </option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
