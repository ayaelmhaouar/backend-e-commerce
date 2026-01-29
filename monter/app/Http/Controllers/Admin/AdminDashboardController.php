<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Session;
class AdminDashboardController extends Controller
{
    public function index()
    {
          Session::put('page','dashbord');
        return view('admin.dashboard');
    }
}
