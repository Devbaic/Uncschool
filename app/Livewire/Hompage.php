<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Subject;
use App\Models\TimeTable;
class Hompage extends Component
{
    public function render()
    {
        $sub=Subject::orderBy('name','ASC')->get();
        
        return view('livewire.hompage',[
            'sub'=>$sub
        ]);
    }
}
