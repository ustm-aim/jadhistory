<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\models\User;

class loginController extends Controller
{
    //
    public function sign_In(Request $request){

        if(!$request->input('staffId') && !$request->input('staffPassword')){
            return "sila isi staff id dan password";
        }
        

    $login = User::where('idAuditor', '=', $request->input('staffId'));    
    $rs = $login->first();
    
    if(!$rs){
        return"tiada data";
    }
    if(hash::check($request->input('staffPassword'),$rs->passwordAuditor))
    {
        return response()->json($rs, 200);
    }else{
        return "kata laluan tidak betul";
    }
}
}
