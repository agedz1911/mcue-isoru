<?php

use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\CategoryVisiting;

new #[Title('Visiting')]
class extends Component
{
    public function render()
    {
        $visitings = CategoryVisiting::with('visitings')->get();
        return view('pages.⚡visiting.visiting', [
            'visitings' => $visitings,
        ]);
    }
};
