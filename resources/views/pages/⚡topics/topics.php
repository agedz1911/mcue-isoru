<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Topics')] class extends Component
{
    public function render()
    {
        $topics = \App\Models\Topic::orderBy('no_urut', 'asc')->where('is_active', true)->get();
        $uniqueCategories = $topics->pluck('category')->unique();
        return view('pages.⚡topics.topics', [
            'topics' => $topics,
            'uniqueCategories' => $uniqueCategories,
        ]);
    }
};
