<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\SubSpeciality;
use Livewire\WithPagination;
class SubSpecialities extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search ;
    public $orderField='name';
    public $orderDirection='asc';   

    public function render()
    {
    $subSpecialities=SubSpeciality::query()
        ->where('name','like',"%$this->search%")
        ->orderBy($this->orderField,$this->orderDirection)
        ->paginate(env('PAGINATION_COUNT', 10));
        
        return view('livewire.sub-specialities', compact('subSpecialities'));
    }

    public function orderBy($field)
    {
        $this->orderField = $field;
        if($this->orderDirection=='asc')
            $this->orderDirection='desc';
    else{
            $this->orderDirection='asc';

}

    }

    public function clearSearch()
    {
        $this->search='';
    } 
}