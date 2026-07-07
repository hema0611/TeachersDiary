<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(){
        $currentuserid= Auth() ->teacher()->id;
        $userinfo=Teacher::Where('id','=',$currentuserid)->first();
        return view('profile',compact('userprofile','userinfo'));
    }
}
