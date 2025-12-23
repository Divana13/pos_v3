<?php

namespace App\Livewire;

use Livewire\Component;

class TopBar extends Component
{

    public function openModal()
    {
        $this->dispatch('open-modal');
    }
    public function render()
    {
        return view('livewire.top-bar');
    }
}
