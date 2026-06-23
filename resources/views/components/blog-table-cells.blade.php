@props(['post'])


<flux:table.cell>
    <div class="font-medium">
        {{ $post->title }}
    </div>
</flux:table.cell>

<flux:table.cell>
    {{ $post->updated_at->format('Y-m-d H:i') }}
</flux:table.cell>

<flux:table.cell>
    <div class="flex gap-2">
        <a href="{{ route('admin.blogs.edit', $post) }}">
            <flux:button size="sm" variant="primary" color="indigo">
                Edit
            </flux:button>
        </a>

        <form method="POST" action="{{ route('admin.blogs.destroy', $post) }}">
            @csrf
            @method('DELETE')

            <flux:button size="sm" type="submit" variant="danger" color="red">
                Delete
            </flux:button>
        </form>
    </div>
</flux:table.cell>
