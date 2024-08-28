<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;

class calender extends Component
{
    /**
     * Create a new component instance.
     */

     public $selected;
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function isSelected(string $option): bool
    {
        return $option === $this->selected;
    }
    public function render(): View|Closure|string
    {
        $calender = DB::table('calendar_data')
            ->whereBetween('due_date', [date('Y-m-01 00:00:00'), date('Y-m-t 23:59:59')])
            ->get()
            ->groupBy('stateId')
            ->toArray();

        return view('components.calender')->with(['calenders' => $calender]);
        //return view('components.calender');
    }
}
