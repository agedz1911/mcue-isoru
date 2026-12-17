<?php

use App\Models\ImportantDate;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Important Dates')]
class extends Component
{
    public function render()
    {
        $importantDates = ImportantDate::where('is_active', true)->orderBy('no_urut', 'asc')->get();
        return view('pages.⚡important-dates.important-dates', compact('importantDates'));
    }
};
