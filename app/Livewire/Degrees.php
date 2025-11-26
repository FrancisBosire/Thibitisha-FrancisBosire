<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Degree;

class Degrees extends Component
{
    use WithPagination;

    public $search = '';

    protected $paginationTheme = 'bootstrap';

    // Reset pagination when search changes
    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Delete a degree
    public function delete($id)
    {
        $degree = Degree::findOrFail($id);
        $degree->delete();

        // Live flash message
        session()->flash('success', 'Degree deleted successfully!');
    }

    public function render()
    {
        $degrees = Degree::query()
            ->where('name', 'like', '%'.$this->search.'%')
            ->orWhere('abbrev', 'like', '%'.$this->search.'%')
            ->orWhere('abbreviation', 'like', '%'.$this->search.'%')
            ->latest()
            ->paginate(10);

        return view('livewire.degrees', compact('degrees'));
    }
}
