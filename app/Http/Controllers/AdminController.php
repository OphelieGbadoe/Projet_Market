<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //

    public function dashboard()
    {
               return view('admin.main');
    }
  
    public function Show_Users()
    {
               return view('admin.users');
    }
    public function Update_Users()
    {
               return view('admin.addUsers');
    }
    public function Index()
    {
        $users = User::all();
        return view('admin.users')->with('users', $users);
    }
}
