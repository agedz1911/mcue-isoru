<?php

use App\Models\CategoryCommittee;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Organizing Committee')]
class extends Component
{
    public bool $ready = false;

    public function loadCommittees(): void
    {
        $this->ready = true;
    }

    public function render()
    {
        $categories = $this->ready
            ? CategoryCommittee::query()
                ->where('is_active', true)
                ->with(['committees' => fn ($query) => $query->where('is_active', true)->orderBy('no_urut')])
                ->orderBy('no_urut')
                ->get()
                ->filter(fn ($category) => $category->committees->isNotEmpty())
            : collect();

        return view('pages.⚡committee.committee', compact('categories'));
    }
};
