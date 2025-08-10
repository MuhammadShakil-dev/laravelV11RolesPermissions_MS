<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    protected $table = 'roles';

    static public function getRecord()
    {
        // return self::get();   // self mean this(Role) model
        return Role::get();   // Role is model name
    }

    static public function getSingle($id)
    {
        return Role::find($id);   // Role is model name
    }
}
