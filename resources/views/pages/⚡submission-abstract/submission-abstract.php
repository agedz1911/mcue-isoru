<?php

use App\Models\GuidelineAbstract;
use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Abstract Submission')]
class extends Component
{
    public function render()
    {
        $guidelineAbstracts = GuidelineAbstract::with('categoryAbstract')
            ->whereHas('categoryAbstract', fn($query) => $query->where('name', 'freepaper'))
            ->orderBy('no_urut', 'asc')->get();
        $faqs = GuidelineAbstract::with('categoryAbstract')
            ->whereHas('categoryAbstract', fn($query) => $query->where('name', 'faq'))
            ->orderBy('no_urut', 'asc')->get();
        return view('pages.⚡submission-abstract.submission-abstract', [
            'guidelineAbstracts' => $guidelineAbstracts,
            'faqs' => $faqs,
        ]);
    }
};
