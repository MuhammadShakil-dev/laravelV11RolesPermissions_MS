<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use App\Models\PermissionRole;
use Hash;
use Auth;

class UserController extends Controller
{
    
    public function userList() 
    {
        $permissionRole = PermissionRole::getPermission('User', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }

        $data['permissionAdd'] = PermissionRole::getPermission('Add User', Auth::user()->role_id);
        $data['permissionEdit'] = PermissionRole::getPermission('Edit User', Auth::user()->role_id);
        $data['permissionDelete'] = PermissionRole::getPermission('Delete User', Auth::user()->role_id);

        $data['getRecord'] = User::getRecord();  
        
        return view('users.list',$data); 
    }

     public function addUser() 
    {
        $permissionRole = PermissionRole::getPermission('Add User', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }

        $data['getRole'] = Role::getRecord();
        return view('users.add',$data); 
    }


    public function insertUser(Request $request) 
    {
        $permissionRole = PermissionRole::getPermission('Add User', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }

        request()->validate([
            'email' => 'required|email|unique:users',
        ]);
        $user = new User;
        $user->name =  trim($request->name);
        $user->email = trim($request->email);
        $user->password = Hash::make($request->password);
        $user->role_id = trim($request->role_id);
        $user->save();

        return redirect('panel/user')->with('success',"User Successfully Created");
    }


    public function editUser($id) 
    {
        $permissionRole = PermissionRole::getPermission('Edit User', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }

        $data['getRecord'] = User::getSingle($id);
        $data['getRole'] = Role::getRecord();

        return view('users.edit',$data);
    }



    public function updateUser($id, Request $request) 
    {
        $permissionRole = PermissionRole::getPermission('Edit User', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }
        
        $user = User::getSingle($id);
        $user->name =  trim($request->name);
        // $user->email = trim($request->email);
        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);  
        }
        $user->role_id = trim($request->role_id);
        $user->save();

        return redirect('panel/user')->with('success',"User Successfully Updated");

    }

    public function deleteUser($id) 
    {
        $permissionRole = PermissionRole::getPermission('Delete User', Auth::user()->role_id);
        if (empty($permissionRole)) 
        {
            abort(404);
        }

        $user = User::getSingle($id);
        $user->delete();

        return redirect('panel/user')->with('deleting',"User Successfully Deleted");
    }
}
