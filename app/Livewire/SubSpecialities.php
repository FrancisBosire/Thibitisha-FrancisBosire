<?php

namespace App\Livewire;

use App\Models\Speciality;
use Livewire\Component;
use App\Models\SubSpeciality;
use App\Rules\AlphaSpaces;
use Livewire\WithPagination;
class SubSpecialities extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search ;
    public $orderField='name';
    public $orderDirection='asc'; 
    public $id, $name, $speciality;  
    public $showForm = false;
    public $isEditing = false;


    public function render()
    {
        $specialities=Speciality::all();
        
    $subSpecialities=SubSpeciality::query()
        ->where('name','like',"%$this->search%")
        ->orderBy($this->orderField,$this->orderDirection)
        ->paginate(env('PAGINATION_COUNT', 10));
        
        return view('livewire.sub-specialities', compact('subSpecialities', 'specialities'));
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
        'name'=> ['required','max:30', new AlphaSpaces],
        'speciality' =>['required','int']
    ];
    }

    public function clearSearch()
    {
        $this->search='';
    }
    
    public function add()
    {
        $this->reset();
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
        SubSpeciality::create([
            'name' => $this->name,
            'speciality_id' => $this->speciality,
        ]);
        $this->reset();
        $this->showForm=false;

        //give message back to user
        session()->flash('success', 'Sub Speciality Added Successfully');
    
}
     
      public function edit($id)
      {
          //select based on id
          $SubSpeciality = SubSpeciality::findOrFail($id);
          $this->name = $SubSpeciality->name;
          $this->id = $SubSpeciality->id;
          $this->speciality = $SubSpeciality->speciality_id;
     
          $this->showForm=true;
          $this->isEditing=true;
      }

      public function update($id)
      {
        $SubSpeciality = SubSpeciality::findOrFail($id);
        $SubSpeciality->name = $this->name;
        $SubSpeciality->speciality_id = $this->speciality;
        $SubSpeciality->save();

        $this->reset();
        $this->isEditing = false;
        $this->showForm=false;
        session()->flash('success', 'Sub Speciality Updated Successfully');
      }

      public function destroy($id)
      {
        $SubSpeciality = SubSpeciality::findOrFail($id);
        $SubSpeciality->delete();

        session()->flash('success', 'Sub Speciality Deleted Successfully');
      }
}