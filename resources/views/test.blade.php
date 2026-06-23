<x-page-head title="Test" />

<div id="test" class="grid">
<x-blog-nav />
 <div>
    <flux:card id="fluxCard" class="w-full overflow-hidden">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Title</flux:table.column>
                <flux:table.column sortable direction="desc">Date</flux:table.column>
                <flux:table.column class="justify-center">Action</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>

                @foreach($posts as $post)

                    <flux:table.row>
                        <flux:table.cell>
                            {{ $post->title }}
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $post->updated_at->format('Y-m-d H:i') }}
                        </flux:table.cell>

                        <flux:table.cell>
                            <div class="flex flex-row gap-2 justify-end">
                                <a href="{{ route('admin.blogs.edit', $post) }}">
                                    <flux:button
                                        variant="primary"
                                        size="sm"
                                        color="indigo"
                                    >
                                        Edit
                                    </flux:button>
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.blogs.destroy', $post) }}"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <flux:button
                                        type="submit"
                                        variant="danger"
                                        size="sm"
                                    >
                                        Delete
                                    </flux:button>
                                </form>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>

                @endforeach

            </flux:table.rows>
        </flux:table>
        <div class="flex justify-center mt-6">
            <a href="{{ route('admin.blogs.create') }}">
                <flux:button variant="primary" class="w-40 cursor-pointer" color="emerald">
                    New Blog Card
                </flux:button>
            </a>
        </div>
    </flux:card>
    </div>
</div>

