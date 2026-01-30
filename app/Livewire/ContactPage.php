<?php

namespace App\Livewire;

use Livewire\Component;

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

    public function sendMessage()
    {
        $this->validate();

        // This part actually sends the email to your inbox
        \Illuminate\Support\Facades\Mail::raw("New Message from: " . $this->name . "\nEmail: " . $this->email . "\n\n" . $this->message, function ($message) {
            $message->to('bizrate1919@gmail.com')
                    ->subject('New Portfolio Message from ' . $this->name);
        });

        // This shows the green box on your screen
        $this->successMessage = "Thank you! Bisrat has received your message.";

        $this->reset(['name', 'email', 'message']);
    }

    public function render()
    {
        return view('livewire.contact-page');
    }
}
