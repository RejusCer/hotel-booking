<x-admin-layout :title="$type->exists ? 'Edit room type' : 'Add room type'">
    <form method="post" class="inventory-form grid max-w-lg gap-5" action="{{ $type->exists ? route('admin.room-types.update', $type) : route('admin.room-types.store') }}">
        @csrf
        @if($type->exists) @method('PUT') @endif
        <label>Name
            <input required name="name" maxlength="255" value="{{ old('name', $type->name) }}">
        </label>
        <label>Description (optional)
            <textarea name="description" rows="3" maxlength="5000">{{ old('description', $type->description) }}</textarea>
        </label>
        <label>Guest capacity
            <input required type="number" min="1" max="65535" name="capacity" value="{{ old('capacity', $type->capacity) }}">
        </label>
        <label>Nightly rate (€)
            <input required type="number" min="0.01" step="0.01" name="price" value="{{ old('price', $type->exists ? number_format($type->price_per_night_cents / 100, 2, '.', '') : '') }}">
        </label>
        <label>Status
            <select name="is_active">
                <option value="1">Active</option>
                <option value="0" @selected(!old('is_active', $type->is_active ?? true))>Inactive</option>
            </select>
        </label>
        <x-button>Save room type</x-button>
        <a class="text-center underline" href="{{ route('admin.room-types.index') }}">Cancel</a>
    </form>
</x-admin-layout>
