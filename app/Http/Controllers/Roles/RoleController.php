<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use App\Models\PermissionRole;
use Auth;

class RoleController extends Controller
{
    public function list() 
    {
        $permissionRole = PermissionRole::getPermission('Role', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }

        $data['permissionAdd'] = PermissionRole::getPermission('Add Role', Auth::user()->role_id);
        $data['permissionEdit'] = PermissionRole::getPermission('Edit Role', Auth::user()->role_id);
        $data['permissionDelete'] = PermissionRole::getPermission('Delete Role', Auth::user()->role_id);
        
        $data['getRecord'] = Role::getRecord();
        return view('roles.list',$data);
    }

     public function add() 
    {
        $permissionRole = PermissionRole::getPermission('Add Role', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }

        $getPermission = Permission::getRecord();
        // dd($getPermission);
        $data['getPermission'] = $getPermission;
        
        return view('roles.add',$data); 
    }

    public function insert(Request $request) 
    {
        $permissionRole = PermissionRole::getPermission('Add Role', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }

        // return view('roles.add'); 
        // dd($request->all());
        $save = new Role;
        $save->name = $request->name;
        $save->save();


        PermissionRole::InsertUpdateRecord($request->permission_id, $save->id);

        return redirect('role/list')->with('success',"Role Successfully Created");
    }


    public function edit($id) 
    {
        
        $permissionRole = PermissionRole::getPermission('Edit Role', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }

        $data['getRecord'] = Role::getSingle($id);
        $data['getPermission'] = Permission::getRecord();
        $data['getRolePermission'] = PermissionRole::getRolePermission($id);
        return view('roles.edit',$data);
    }

    public function update($id, Request $request) 
    {
        $permissionRole = PermissionRole::getPermission('Edit Role', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }

        $save = Role::getSingle($id);
        $save->name = $request->name;
        $save->save();

        PermissionRole::InsertUpdateRecord($request->permission_id, $save->id);

        return redirect('role/list')->with('success',"Role Successfully Updated");
    }

    public function delete($id) 
    {
        $permissionRole = PermissionRole::getPermission('Delete Role', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }

        $save = Role::getSingle($id);
        $save->delete();

        return redirect('role/list')->with('success',"Role Successfully Deleted");
    }
}
