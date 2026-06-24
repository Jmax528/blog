@props(['post'])


<flux:card class="blogCard flex flex-col h-[500px] w-5/6 overflow-hidden">

    @if($post->media)
        <div class="h-48 flex items-center justify-center overflow-hidden">
            <img
                src="{{ Storage::url($post->media) }}"
                alt=""
                class="max-h-full max-w-full object-contain"
            >
        </div>
    @endif


    <div class="p-4 flex-1 flex flex-col gap-2 max-h-[240px]">
        <flux:heading class="pt-3 text-xl text-balance font-semibold text-lg text-emerald-500 shadow-[inset_0px_1px_--theme(--color-white/.2)]">
            {{ $post->title }}
        </flux:heading>

        <br>

        @if($post->published_at)
            <p name="published_at" class="mb-2 text-xs">
                My favorite date and time: {{ $post->published_at->format('Y-m-d\ T H:i') }}
            </p>
        @endif

        <flux:text class="pb-2 text-sm text-zinc-900 dark:text-zinc-100">
            {{ $post->intro }}
        </flux:text>

        <div class="line-clamp-6 flex-1 overflow-y-auto rounded p-2 text-sm
            break-words whitespace-pre-wrap hover:bg-[#232226] hover:text-white">
            {{ $post->body }}
        </div>

    </div>


    <div class="p-4 flex-1 flex flex-col gap-2 max-h-[30px] justify-center">
        <p name="date" class="mb-2 text-xs">Last edit: {{ $post->updated_at->format('M HS Y, h:i:s') }}</p>
    </div>
</flux:card>

