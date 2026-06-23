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
