<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Phattarachai\LaravelMobileDetect\Agent;

class Formview extends Component
{
    
    /**
     * Create a new component instance.
     */
    public $data;

    public function __construct()
    {
        dd("aaa");
        //
       // $this->data=$data;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $agent=new Agent();
        $ismobile=$agent->isMobile()?"1":"0";
        return view('components.form-view')->with(['agent'=>$ismobile]);
    }
}
