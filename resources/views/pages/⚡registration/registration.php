<?php

use App\Models\CategoryReg;
use App\Models\RegInfo;
use App\Models\Accommodation;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Registration & Accommodation')]
class extends Component
{
    public function render()
    {
        $regInfos = RegInfo::where('is_active', true)->get();
        $accommodations = Accommodation::where('is_active', true)->get();
        $regions = CategoryReg::query()
            ->where('is_active', true)
            ->with(['registrations' => fn ($query) => $query->where('is_Active', true)->orderBy('id')])
            ->orderBy('wilayah_registration')
            ->orderBy('category_registration')
            ->orderBy('id')
            ->get()
            ->groupBy('wilayah_registration');

        return view('pages.⚡registration.registration', compact('regInfos', 'regions', 'accommodations'));
    }
};
