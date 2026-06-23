<x-page-head title="Blogs"/>
<div id="gridArea" class="grid">
    <x-blog-nav />

    <div id="fluxContent">
        <div id="gridArea2" class="grid">




        <flux:table id="gridArea2" :paginate="$posts" class="">

            @foreach($posts as $post)
                <x-blog-card :post="$post"/>
            @endforeach
        </flux:table>
    </div>
    </div>
</div>
{{ $posts->links() }}

@livewireScripts
@fluxScripts
<flux:footer>
    <h5>Jalen</h5>
</flux:footer>


