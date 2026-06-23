<form action="{{ route('admin.blogs.destroy', ['blog' => $post->id]) }}" method="POST" class="flex flex-col gap-2">
    @csrf
    @method('DELETE')
    <button type="submit" id="destroyBtn" class="bg-red-600 hover:bg-yellow-500 text-white px-3 py-1">Delete</button>
</form>
