<?php

namespace App\Http\Controllers\Backend;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Traits\HasRoles;

class UserController extends Controller
{
    use HasRoles;
    function index(){
        $customers = User::role('customer')->with('roles')->get();
        return view("backend.users.customer", compact('customers'));
    }
    function createIndex(){
        $roles = Role::all();
        return view('backend.users.add-customer', compact('roles'));
    }
    function edit($id){
        $roles = Role::all();
        $user = User::findOrFail($id);
        return view('backend.users.edit-customer', compact('roles', 'user'));
    }
    function createOrUpdate(Request $request, $id = null)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
            'password' => $id ? 'nullable|min:6' : 'required|min:6',
        ]);
    
        // CREATE or UPDATE
        $user = $id ? User::findOrFail($id) : new User();
    
        $user->name  = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
    
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
    
        $user->save();
    
        $user->syncRoles([$request->role]);
    
        return redirect()->back()->with('success', $id ? 'User updated' : 'User created');
    }
    function delete($id){
        $user = User::findOrFail($id);
        $user->delete();
        return back()->with('msg', 'User Deleted Succesfully');
    }


    //* Admin Management
    function adminIndex() {
        $admins = User::whereDoesntHave('roles', function($query) {
            $query->where('name', 'customer');
        })->with('roles')->get();
    
        return view('backend.managements.admin-users', compact('admins'));
    }

    //*Role
    function roleIndex() {
        $roles = Role::with('permissions')->get();
        return view('backend.managements.roles-permission', compact('roles'));
    }
    
}
