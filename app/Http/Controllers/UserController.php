<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission; // ✅ Use this
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('roles')->get(); // Eager load roles
        return view('user.index', compact('users'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        $permissions = Permission::all();

    return view('user.create', compact('roles','permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     //
    //     User::create([
    //         "name" => $request->name,
    //         "email" => $request->email,
    //         "password" => Hash::make($request->password)
            
    //     ]);

    //     return redirect()->route('user.index')->with('success',"User create successfull");
    // }
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'role' => 'required',
        'permissions' => 'nullable|array'

    ]);

    $user = User::create([
        "name" => $request->name,
        "email" => $request->email,
        "password" => Hash::make($request->password)
    ]);

    $user->assignRole($request->role);
    if ($request->has('permissions')) {
        $user->givePermissionTo($request->permissions);
    }

    return redirect()->route('user.index')->with('success',"User created successfully");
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
    // public function edit(string $id)
    // {
    //     //
    //     $user = User::find($id);
    //     return view('user.edit',compact('user'));
    // }
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        $permissions = Permission::all();
        $userPermissions = $user->permissions->pluck('name')->toArray();
        return view('user.edit', compact('user', 'roles', 'permissions', 'userPermissions'));
    }
    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255',
           
    //     ]);
    
    //     $user = User::find($id);
    
    //     $user->name = $request->name;
    //     $user->email = $request->email;
    
    //     // Update the password only if a new one is provided
    //     if ($request->filled('password')) {
    //         $user->password = Hash::make($request->password);
    //     }
    
    //     $user->save();
    
    //     return redirect()->back()->with('success', "User updated successfully");
    // }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'role' => 'required',
            'permissions' => 'nullable|array'
        ]);
    
        $user = User::findOrFail($id);
    
        $user->name = $request->name;
        $user->email = $request->email;
    
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
    
        $user->save();
    
        // Prevent self role update if admin
        if (auth()->id() != $user->id) {
            // Sync role and permissions only if editing someone else
            $user->syncRoles([$request->role]);
    
            if ($request->has('permissions')) {
                $user->syncPermissions($request->permissions);
            } else {
                $user->syncPermissions([]);
            }
        }
    
        return redirect()->route('user.index')->with('success', "User updated successfully");
    }
    

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', "User deleted successfully");
    }
}
