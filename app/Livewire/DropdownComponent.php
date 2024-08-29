<?php

namespace App\Livewire;

use Livewire\Attributes\Computed;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class DropdownComponent extends Component
{
    public $selectedValue;
    public $type;
    public $items = [];

    public $count = 0;

    public function mount()
    {
        // Initialize with default items or an empty list
        $this->items = DB::table('calendar_data')
            ->whereBetween('due_date', [date('Y-m-01 00:00:00'), date('Y-m-t 23:59:59')])
            ->get()
            ->groupBy('stateId')
            ->toArray();
    }

    public function increment()
    {

        $this->count++;

    }



    #[Computed()]

    public function updatedSelectedValue()
    {
        $this->getData();
    }

    #[Computed()]

    public function updatedType()
    {
        $this->getData();
    }

    function getData()
    {
        $value = explode("~", $this->selectedValue);
        // dd($value[0]);
        if (sizeof($value) == 1) {
            $value[0] = date('Y-m-01 00:00:00');
            $value[1] = date('Y-m-t 23:59:59');
        }
        //dd(sizeof($value));
        if ($this->type != "") {
            $typ = [$this->type];
        } else {
            $typ = ['PCS', 'ECS'];
        }
        //dd($typ);
        $this->items = DB::table('calendar_data')
            ->whereBetween('due_date', [$value[0], $value[1]])
            ->whereIn('type', $typ)
            ->get()
            ->groupBy('stateId')
            ->toArray();

    }
    public function render()
    {

        return view('livewire.dropdown-component');
    }
}
