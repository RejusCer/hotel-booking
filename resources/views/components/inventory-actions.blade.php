@props(['resource', 'item', 'label'])
<div class="flex items-center gap-5 text-sm font-semibold">
    <a class="underline underline-offset-4" href="{{ route('admin.'.$resource.'.edit', $item) }}" aria-label="Edit {{ $label }}">Edit</a>
    <form method="post" action="{{ route('admin.'.$resource.'.destroy', $item) }}"
          x-data @submit="if (!confirm('Delete this inventory entry?')) $event.preventDefault()">
        @csrf
        @method('DELETE')
        <button class="cursor-pointer text-red-800 hover:underline" aria-label="Delete {{ $label }}">Delete</button>
    </form>
</div>
