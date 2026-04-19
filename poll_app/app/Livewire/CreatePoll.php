<?php

namespace App\Livewire;

use App\Models\Poll;
use Livewire\Component;
use Symfony\Component\CssSelector\Node\FunctionNode;

class CreatePoll extends Component
{
    public $title;
    public $options= [''];


    protected $rules=[
            'title'=>'required|min:3|max:255',
            'options'=>'required|array|min:1|max:10',
            'options.*'=>'required|min:1|max:255',

    ];
    protected $message= [
        'options.*'=>"options values shouldnot be empty",
    ];
    public function render()
    {
        return view('livewire.create-poll');
    }
    public function addOptions(){
        $this->options[] = '';
    }


    public function removeOptions($index){
        unset($this->options[$index]);
        $this->options = array_values($this->options);
    }

    public function createPoll(){
        $this ->validate();
        $poll =Poll::create([
            'title'=>$this->title
        ]);

        foreach($this->options as $optionsName){
            $poll->Options()->create(['name'=>$optionsName]);
        }

        $this->reset(['title','options']);
        $this->dispatch('pollCreated');
    }
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }


}
