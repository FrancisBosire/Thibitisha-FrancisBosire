<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInstitutionRequest;
use App\Http\Requests\UpdateInstitutionRequest;
use App\Models\Institution;
use Illuminate\Http\Request;

class InstitutionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $query = Institution::query();

    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('abbrev', 'like', "%{$search}%");
    }

    $institutions = $query->latest()->paginate(10);

    if ($request->ajax()) {
        return view('institutions.partials.table', compact('institutions'))->render();
    }

    return view('institutions.index', compact('institutions'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('institutions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInstitutionRequest $request)
    {
        Institution::create([
            'name' => $request->name,
            'abbrev' => $request->abbrev,
        ]);

        return redirect()->route('institutions.index')
            ->with('success', 'Institution created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Institution $institution)
    {
        return view('institutions.show', compact('institution'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Institution $institution)
    {
        return view('institutions.edit', compact('institution'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInstitutionRequest $request, Institution $institution)
    {
        $institution->update([
            'name' => $request->name,
            'abbrev' => $request->abbrev,
        ]);

        return redirect()->route('institutions.index')
            ->with('success', 'Institution updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Institution $institution)
    {
        $institution->delete();

        return redirect()->route('institutions.index')
            ->with('success', 'Institution deleted successfully!');
    }
}
