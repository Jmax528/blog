@fluxAppearance

<x-page-head title="Admin | Blogs" />
<div id="gridArea" class="grid">
    <x-blog-nav />
    <div>
        <flux:card id="fluxContent" class="w-full overflow-hidden">
            <
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Title</flux:table.column>
                    <flux:table.column sortable direction="desc">Date</flux:table.column>
                    <flux:table.column class="justify-end">Action</flux:table.column>
                </flux:table.columns>

                @foreach($posts as $post)
                    <flux:table.row>

                    <x-blog-table-cells :post="$post" />
                    </flux:table.row>
                @endforeach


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

@livewireScripts
@fluxScripts
<flux:footer>
    <h5>Jalen</h5>
</flux:footer>


