<x-page-head title="Blogs"/>
<div id="gridArea" class="grid">
    <x-blog-nav />

        <flux:table id="fluxContent" :paginate="$posts" class="">

            @foreach($posts as $post)
                <x-blog-card :post="$post"/>
            @endforeach
        </flux:table>
    </div>

{{ $posts->links() }}

@livewireScripts
@fluxScripts
<flux:footer>
    <h5>Jalen</h5>
</flux:footer>


