<?php

namespace App\Livewire;

use App\Models\Status;
use Livewire\Component;
use Livewire\WithPagination;
use App\Rules\AlphaSpaces;

class Statuses extends Component
{
     use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search ;
    public $orderField='name';
    public $orderDirection='asc'; 
    public $id, $name, $description;  
    public $showForm = false;
    public $isEditing = false;
    

    public function render()
    {
        
        
    $statuses=Status::query()
        ->where('name','like',"%$this->search%")
        ->orderBy($this->orderField,$this->orderDirection)
        ->paginate(env('PAGINATION_COUNT', 10));
        
        return view('livewire.statuses', compact('statuses',));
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
    public function rules()
    {
      return[
        'name'=> ['required','max:30', 'alpha'],
        'description' =>['max:255', new AlphaSpaces]
    ];
    }

    public function clearSearch()
    {
        $this->search='';
    }
    
    public function add()
    {
        $this->reset();
        $this->resetValidation();
        $this->showForm = true;
    }

    public function cancel()
    {
        $this->reset();
        $this->showForm = false;
    }

    public function store()
    {
        //validation
         $this->validate();
        //save
        Status::create([
            'name' => $this->name,
            'description' => $this->description,
        ]);
        $this->reset();
        $this->resetValidation();
        $this->showForm=false;

        //give message back to user
        session()->flash('success', 'Status Added Successfully');
    
}
     
      public function edit($id)
      {
          //select based on id
          $Status = Status::findOrFail($id);
          $this->name = $Status->name;
          $this->id = $Status->id;
          $this->description = $Status->description;
     
          $this->showForm=true;
          $this->isEditing=true;
      }

      public function update($id)
      {
        //validation
         $this->validate();
        //update
        $Status = Status::findOrFail($id);
        $Status->name = $this->name;
        $Status->description = $this->description;
        $Status->save();

        $this->reset();
        $this->resetValidation();
        $this->isEditing = false;
        $this->showForm=false;
        session()->flash('success', 'Status Updated Successfully');
      }

      public function destroy($id)
      {
        $Status = Status ::findOrFail($id);
        $Status->delete();

        session()->flash('success', 'Status Deleted Successfully');
      }
}