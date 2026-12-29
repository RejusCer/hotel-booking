@props(['name', 'label', 'type' => 'text', 'autocomplete' => null])
<div @if ($type === 'password') x-data="{ visible: false }" @endif>
    <label class="mb-2 block text-sm font-semibold" for="{{ $name }}">{{ $label }}</label>
    <div class="relative">
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" required
            autocomplete="{{ $autocomplete ?? $name }}"
            @if ($type === 'password')
                :type="visible ? 'text' : 'password'"
            @else
                value="{{ is_string(old($name)) ? old($name) : '' }}"
            @endif
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
            {{ $attributes->class(['w-full rounded-lg border border-stone-300 bg-white px-4 py-3 focus:outline-2 focus:outline-teal-700', 'pr-20' => $type === 'password']) }}>
        @if ($type === 'password')
            <button type="button" class="absolute inset-y-0 right-0 cursor-pointer px-4 text-sm font-semibold"
                x-cloak @click="visible = !visible" aria-controls="{{ $name }}"
                x-text="visible ? 'Hide' : 'Show'"></button>
        @endif
    </div>
    @error($name)<p id="{{ $name }}-error" role="alert" class="mt-1 text-sm text-red-800">{{ $message }}</p>@enderror
</div>
