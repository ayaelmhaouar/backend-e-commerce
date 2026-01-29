<?php

namespace App\Http\Controllers\Admin;

use Session;

use App\Models\Admin;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Services\Admin\AdminService;




use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\LoginRequest;

class AdminController extends Controller
{

   // Propriété pour stocker le service
    protected $adminService;

    
    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }



   public function create(){
    return view('admin.login');
   }


   public function store (LoginRequest $request){
       $data=$request->all();
       $loginStatus=$this->adminService->login($data);
       if ($loginStatus==1){
         return redirect()->route('admin.dashboard');
       }else{
         return redirect()->back()->with('error_message','Invalid Email or Password!');
       }
   
}
    public function edit(){
      
      Session::put('page','edit');

      return view('admin.edit');
    }


   public function destory(Admin $admin){
     Auth::guard('admin')->logout();
return redirect()->route('admin.login');
   }



   public function verifyPassword(Request $request)
   {
     $request->validate([
        'current_pwd' => 'required',
        'new_pwd' => 'required|min:6|confirmed',
    ]);

    $status = $this->adminService->verifyPassword($request->all());

    if ($status) {
        return redirect()->back()->with('flash_message_success', 'Mot de passe modifié avec succès');
    } else {
        return redirect()->back()->with('flash_message_error', 'Mot de passe actuel incorrect');
    }
}  
     }
