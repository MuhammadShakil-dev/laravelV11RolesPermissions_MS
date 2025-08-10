<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

     static public function getRecord()
    {
        // return self::orderBy('id', 'desc')->get();   // self mean this(User) model
        //  // or
        // return User::orderBy('id', 'desc')->get();   // (User) model

        // join Query
        return User::select('users.*', 'roles.name as role_name')
         ->join('roles', 'roles.id', '=', 'users.role_id')
         ->orderBy('users.id', 'desc')->get();

    }

    static public function getSingle($id)
    {
        // return User::find($id);   // Role is model name
         // or
        return self::find($id);   // Role is model name
    }

}
