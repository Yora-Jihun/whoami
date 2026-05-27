<?php

namespace App\Livewire;

use Livewire\Component;

class ProjectDropdown extends Component
{
    public bool $open = false;

    public function toggle()
    {
        $this->open = !$this->open;
    }

    public function render()
    {
        return view('livewire.project-dropdown');
    }
}