<?php

namespace App\Livewire;

use App\Models\Options;
use Livewire\Component;

use function Termwind\render;

class Polls extends Component
{
    protected $listeners = [
        'pollCreated'=>'render',
    ];
    public function render()
    {
        $polls = \App\Models\Poll::with('options.vote')->latest()->get();

        return view('livewire.polls',['polls'=>$polls]);
    }

    public function votes(Options $option ){

        $option->vote()->create();
    }
}
