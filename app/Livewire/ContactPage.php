<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout; // Fixes red lines

class ContactPage extends Component
{
    public $name = '';
    public $email = '';
    public $message = '';
    public $successMessage = '';

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'message' => 'required|min:10',
    ];

    public function sendMessage() {
        $this->validate();
        // Email sending logic here...
        $this->successMessage = "Thank you! Bisrat has received your message.";
        $this->reset(['name', 'email', 'message']);
    }

    #[Layout('components.layouts.app')] // Fixes red lines
    public function render() {
        return view('livewire.contact-page', [
            'socials' => \App\Models\SocialLink::where('is_active', true)->orderBy('sort_order')->get()
        ]);
    }
}
