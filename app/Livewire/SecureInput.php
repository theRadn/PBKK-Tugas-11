<?php

namespace App\Livewire;

use Livewire\Component;

class SecureInput extends Component
{
    public string $prompt = '';

    public int $sisaKarakter = 500;

    public function updatedPrompt(): void
    {
        $this->sisaKarakter = 500 - mb_strlen($this->prompt);
        $this->validateOnly('prompt', [
            'prompt' => 'max:500',
        ]);
    }

    public function render()
    {
        return view('livewire.secure-input');
    }
}
