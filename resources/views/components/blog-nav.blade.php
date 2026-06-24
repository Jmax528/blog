{{--<div id="laraNav">--}}
{{--    @livewire('layout.navigation', [], key('main-navigation'))--}}
{{--</div>--}}

<div id="fluxNav" class="sticky top-0">
    @auth
        <flux:navlist.item href="{{ route('admin.blogs.index') }}">Admin</flux:navlist.item>
    @endauth
    <flux:navlist.item href="{{ route('home-blogs') }}">Home</flux:navlist.item>
    <flux:navlist.item href="#">Products</flux:navlist.item>
    <flux:navlist.item href="#">Pagina's</flux:navlist.item>
</div>
