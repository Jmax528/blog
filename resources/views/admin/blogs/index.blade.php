@fluxAppearance

<x-page-head title="Admin | Blogs" />

<div id="gridArea" class="grid">
{{--    <div id="laraNav">--}}
{{--        <livewire:layout.navigation />--}}
{{--    </div>--}}
    <x-blog-nav />

    <div>
        <flux:card id="fluxContent" class="w-full overflow-hidden">


{{--            flux table with cells is located in admin-posts--}}
            <livewire:admin-posts />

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


<flux:footer>
    <h5>Jalen</h5>
</flux:footer>
@livewireScripts
@fluxScripts
