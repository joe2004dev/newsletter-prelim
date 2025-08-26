<?php

namespace App\Livewire;

use Livewire\Component;

class NewsletterForm extends Component
{

    public $name = '';
    public $email = '';
    public $successMessage = '';

    protected $rules = [
        'name'=> 'required|min:3',
        'email'=> [
            'required',
            'email:rfc',
            'ends_with:@gmail.com,@yahoo.com',
        ]
    ];

    public function updated($propertyName) {
        $this->validateOnly($propertyName);
    }

    public function subscribe() {
        try {
            // Validate the input
            $this->validate();

            // Reset the input fields and set the success message
            $this->reset('name', 'email');
            $this->successMessage = 'You have successfully subscribed to the newsletter!';

            // Dispatch the browser event
            $this->dispatch('clear-message');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->reset('successMessage');
            throw $e;
        } catch (\Exception $e) {
        }
    }
    public function render()
    {
        return view('livewire.newsletter-form');
    }
}