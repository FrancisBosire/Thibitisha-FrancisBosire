<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\Role;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //get all roles
        $roles = Role::all();
        //return the view with roles
        return view('roles.index', ['roles' => $roles]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoleRequest $request)
    {
         Role::create($request->only(['name', 'description']));
        return redirect('roles')->with('success', 'Role created successfully.');
                
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        //route model binding
        //$role = $currentRole;
        return view('roles.edit', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoleRequest $request, Role $role)
    {
        $role-> name = $request->get('name');
        $role-> description = $request->get('description');
        $role-> save();
        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        //exception handling 
        try{
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    
    }catch(QueryException $e){
        Log::error($e);
        return redirect()->route('roles.index')
        ->with('error', 'Sorry, you cannot delete a role with users ');
    }

    

}

}