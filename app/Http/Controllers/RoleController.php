<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    function index(){
        return view("backend.managements.role-add");
    }

    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|unique:roles,name",
        ]);
    
        $role = new Role();
        $role->name = $request->name;
        $role->guard_name = 'web'; 
        $role->save();
    
        return back()->with('success', 'Role Added Successfully');
    }

    public function editRole($id){
        $role = Role::findOrFail($id);
        return view('backend.managements.role-edit', compact('role'));
    }

    public function updateRole(Request $request, $id){
        $request->validate([
            "name" => "required|unique:roles,name",
        ]);
        $role = Role::findOrFail($id);
        $role->name = $request->name;
        $role->guard_name = 'web';
        $role->save();
        return back()->with('success', 'Role Updated Successfully');
    }

    public function delete($id){
        $role = Role::findOrFail($id);
        $role->delete();
        return back()->with('success','Role Deleted Successfully');
    }

    public function updatePermission($id)
    {
        $role = Role::findOrFail($id);
    
        $rolePermissions = $role->permissions()->pluck('name')->toArray();
    
        return view('backend.managements.permission', compact('role', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
{
    $request->validate([
        'permissions' => 'array',
    ]);

    $role->syncPermissions($request->permissions ?? []);

    return redirect()->route('update.permission', $role->id)->with('success', 'Permissions updated successfully.');
}
}
