<?php

namespace App\Livewire;

use Livewire\Component;

class ContactForm extends Component
{
    public string $name = '';
    public string $email = '';
    public string $message = '';

    public function submit()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ]);

        // Handle form submission (mail, etc.)
        $this->reset();
        session()->flash('message', 'Message sent successfully!');
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}