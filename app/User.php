<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','contact','address','status'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function UserValidationRules(){
        return [
            'name'     => 'required|string|max:50',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/|confirmed',
            'contact'  => 'sometimes|regex:/[0-9]{10}/',
            'address'  => 'nullable|string|max:50',
            'status'   => 'sometimes',


        ];
    }

    public function storeUserDetails($request){
        if(isset($request->user_id) && !empty($request->user_id)){
            $user = $this->find($request->id);
            $user = $user->fill(Input::except('_token'));
        } else {
            $user = $this;
        }
        $request['password'] = bcrypt($request->input('password'));
        $user = $user->fill(Input::all());
        $userdata = $user->save();
        return $userdata;
    }

    public function userUpdateValidationRules(){
        return [
            'name'     => 'required|string|max:50',
            'contact'  => 'sometimes|regex:/[0-9]{10}/',
            'address'  => 'nullable|string|max:50',
            'status'   => 'sometimes',

        ];
    }

    public function deleteUserData($request){

        //$user = $this->find($request->id);
    }

    public static function getUserLevel($level){
        $user_level = DB::table('users')->where('level', $level)->first();
        return $user_level;

    }

}
