<?php

namespace App\Services;

use App\Models\User;

class UserServices{
    public function register(array $data):User{

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        /// Example assign default role
        if(isset($data['role_id'])){
            $user->roles()->async([$data['role_id']]);
        }
        return $user;
    }

    public function getAllUserWithRelations(){
        return User::all();
     }

     public function findUserUsingId($id){
        return User::findOrFail($id);
    }


}
