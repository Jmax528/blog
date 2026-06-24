<div>
    <x-search-bar />

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($posts as $post)
            <x-blog-card :post="$post" />
        @empty
            <p>No posts found.</p>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $posts->links() }}
    </div>
</div>
