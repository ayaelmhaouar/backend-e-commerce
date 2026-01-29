<?php
namespace App\Services\Admin;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash;

class AdminService{
    public function login($data){
        if (Auth::guard('admin')->attempt([ 'email' => $data['email'],'password' => $data['mot_de_passe'] ])) {
   $loginStatus=1;
        }else{
            $loginStatus=0;
        }
   return $loginStatus;


        }
        public function verifyPassword($data){
             $admin = Auth::guard('admin')->user();

    // Vérifier ancien mot de passe
    if (!Hash::check($data['current_pwd'], $admin->mot_de_passe)) {
        return false;
    }

    // Enregistrer le NOUVEAU mot de passe (bcrypt)
    $admin->mot_de_passe = Hash::make($data['new_pwd']);
    $admin->save();

    return true;
}
}