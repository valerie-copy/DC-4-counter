<?php

namespace App\Livewire;

use Livewire\Component;


class Counter extends Component
{
    public $count = 0;

    public function increment() //camelCase | not snake_case | not PascalCase
    {
        $this->count++;
    }
    public function decrement()

    {

        if ($this->count > 0){
            $this->count--;
        }else{
            return;
        }
    }

    public function render()
    {
        return view('livewire.counter');
    }
}
