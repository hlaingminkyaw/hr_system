<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   
public function index()
{
    $roles = Role::all();
    return view('roles.index', compact('roles'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::all();
        return view('roles.create', compact('permissions'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'required|array',
        ]);
    
        $role = Role::create(['name' => $request->name]);
        $role->syncPermissions($request->permissions);
    
        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
    
        return view('roles.edit', compact('role', 'permissions'));
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validate the input
        $request->validate([
            'name' => 'required|string|max:255',
            'permissions' => 'array', // must be an array of IDs
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        // Find the role
        $role = Role::findOrFail($id);

        // Update role name
        $role->name = $request->name;
        $role->save();

        // Get permission names from IDs
        $permissionNames = Permission::whereIn('id', $request->permissions)->pluck('name');

        // Sync permissions
        $role->syncPermissions($permissionNames);

        return redirect()->back()->with('success', 'Role updated successfully!');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);
    
        if ($role->name === 'Admin') {
            return redirect()->route('roles.index')->with('error', 'Cannot delete the Admin role.');
        }
    
        $role->delete();
    
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }
    
}
