<?php

use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Venue;

new #[Title('Venue')]
class extends Component
{
    public function render()
    {
        $venue = Venue::with('pictures')->first();
        return view('pages.⚡venue.venue', ['venue' => $venue]);
    }
};
