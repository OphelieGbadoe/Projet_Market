<?php

namespace App\Http\Controllers;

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
  
}
