<?php

use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Contact;

new #[Title('Contacts')]
class extends Component
{
    public function render()
    {
        $contacts = Contact::with('ContactDetails')->get();
        return view('pages.⚡contact.contact', compact('contacts'));
    }
};
