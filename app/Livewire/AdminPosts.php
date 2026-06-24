<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class AdminPosts extends Component
{
    use WithPagination;
    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin-posts', [
            'posts' => Post::query()
                ->where('user_id', auth()->id())
                ->search($this->search)
                ->latest()
                ->paginate(10),
        ]);
    }
}
