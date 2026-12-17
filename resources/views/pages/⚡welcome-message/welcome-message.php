<?php

use App\Models\WelcomeMessage;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Welcome Message')]
class extends Component
{
    public function render()
    {
        $messages = WelcomeMessage::where('is_active', true)->orderBy('no_urut', 'asc')->get();
        return view('pages.⚡welcome-message.welcome-message', [
            'messages' => $messages,
        ]);
    }
};
