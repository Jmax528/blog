<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class AllPosts extends Component
{
    use WithPagination;
    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.all-posts', [
            'posts' => Post::query()
                ->search($this->search)
                ->latest()
                ->paginate(3),
        ]);
    }
}
