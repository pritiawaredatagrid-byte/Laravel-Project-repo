<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class postController extends Controller { 
    function post($name,$last_name){ 
        return view('post',compact('name','last_name')); 
    } 
}
