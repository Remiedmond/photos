<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


use function Laravel\Prompts\select;
class Photoscontroller extends Controller
{
    public function index(){
        return view("index");
    
    
    }

    function contact(){
        return view('contact');
    
    
    }
    function apropos(){
        return redirect('/contact');
    
    
    }

}
