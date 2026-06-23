@props(['post'])

<form action="{{ route('admin.blogs.update', ['blog' => $post->id]) }}" method="post" enctype="multipart/form-data"
      class="flex flex-col gap-2">
    @csrf
    @method('PUT')
    <flux:card class="flex flex-col h-[500px] overflow-hidden">

        <div class="h-48 flex items-center justify-center overflow-hidden">
            <img src="{{ Storage::url($post->media) }}" class="max-h-full max-w-full object-contain" alt="">
        </div>
        <input type="file" name="media" class="cursor-pointer border-2 border-violet-600 p-2">


        <div class="flex-1">
            <flux:textarea resize="none" name="title" class="font-semibold h-12 border-violet-600 p-2 w-4">
                {{ old('title', $post->title) }}
            </flux:textarea>

            <input type="datetime-local" name="published_at"
                   value="{{ $post->published_at?->format('Y-m-d\TH:i') }}">

            <flux:textarea resize="none" name="intro" class="font-semibold h-12 border-violet-600 p-2 w-4">
                {{ old('intro', $post->intro) }}
            </flux:textarea>

            <flux:textarea resize="none" name="body" class="border-2 p-2 w-4">
                {{ old('body', $post->body) }}
            </flux:textarea>
        </div>

        <div class="space-y-2">
            <p name="date" class="mb-2">{{ $post->updated_at->format('Y-m-d\TH:i') }}</p>
        </div>
        <div class="flex w-full justify-between gap-2 mt-auto">
            <flux:button type="submit" variant="primary" class="w-20 cursor-pointer" color="indigo">
                Update
            </flux:button>
        </div>
    </flux:card>
</form>
