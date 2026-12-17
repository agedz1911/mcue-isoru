<?php

use App\Models\CategorySponsor;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Sponsors')] class extends Component
{
    public function render(): View
    {
        $categories = CategorySponsor::query()
            ->where('is_active', true)
            ->whereHas('sponsors', fn ($query) => $query->where('is_active', true))
            ->with(['sponsors' => fn ($query) => $query
                ->where('is_active', true)
                ->orderBy('no_urut')
                ->orderBy('id')])
            ->orderBy('id')
            ->get();

        return view('pages.⚡sponsor.sponsor', compact('categories'));
    }
};
