<div>
<x-search-bar />

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Title</flux:table.column>
            <flux:table.column sortable direction="desc">Date</flux:table.column>
            <flux:table.column class="justify-end">Action</flux:table.column>
        </flux:table.columns>

        @forelse($posts as $post)
            <flux:table.row>
                <x-blog-table-cells :post="$post" />
            </flux:table.row>
        @empty
            <flux:table.row>
                <flux:table.cell colspan="3">
                    No posts found.
                </flux:table.cell>
            </flux:table.row>
        @endforelse
        <div class="flex justify-center mt-4">
            {{ $posts->links() }}
        </div>
    </flux:table>
</div>
