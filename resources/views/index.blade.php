<x-page-head title="Blogs"/>

<div id="gridArea" class="grid">
{{--    <livewire:layout.navigation />--}}
    <x-blog-nav />

    <div id="fluxContent">
        <livewire:all-posts />
    </div>
</div>

<flux:footer>
    <h5>Jalen</h5>
</flux:footer>
@livewireScripts
@fluxScripts


