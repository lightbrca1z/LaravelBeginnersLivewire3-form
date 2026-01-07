<?php

namespace App\Livewire;

use Livewire\Component;

class HelloComponent extends Component
{
    //双方向バインディングされる公開プロパティ
    public $message = "hello, Livewire!";
    public $count = 0;

    public function updateMessage()
    {
        $this->count++;
    }

    public function render()
    {
        return view('livewire.hello-component');
    }
}
