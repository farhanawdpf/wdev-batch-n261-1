<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleController extends Controller
{
    // public function index()
    // {  
    //     return view('home');
    // }

 public function index()
    {  
        $roles = [ 
            'admin',
            'super admin',
            'Editor',
            'viewer'
        ];
        return view('home',compact('roles'));
    }

}
