<?php

use App\Models\BecomeSponsor;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Become a Sponsor')]
class extends Component
{
    public function render()
    {
        $becomeSponsors = BecomeSponsor::where('is_active', true)->get();
        return view('pages.⚡become-sponsor.become-sponsor', [
            'becomeSponsors' => $becomeSponsors,
        ]);
    }
};
