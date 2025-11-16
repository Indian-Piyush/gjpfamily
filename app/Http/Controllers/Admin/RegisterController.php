<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Hash;
use DB;

class RegisterController extends Controller
{
    public function index(){
        $UserRoles = DB::select('select userrole_id,userrole_desc from user_roles where is_active = ? and is_deleted=?', array(1,0));
        return view('Register',['UserRoles'=>$UserRoles]);
    }

    public function RegisterUser(Request $request){
        try{
            //dd($request->all());
            $request->validate([
                'userpass'=>'required|min:5|max:15',
                'mobile'=>'required|min:10|max:10|unique:users',
                //'email'=>'required|email|unique:users'
            ],[
                'userpass.required' => 'Password length should be 5 to 15',
                'mobile.required' => 'Mobile no. required and must be 10 digits',
                //'email.required' => 'Email id required',
            ]);

            $users = new User;
            $users->userrole_id = $request->userrole;
            $users->mobile=$request->mobile;
            $users->email=$request->email;
            $users->userpass=Hash::make($request->userpass);
            $RecordSaved = $users->save();

            if($RecordSaved){
                return redirect('/')->with('Success','User Created Successfully');
            }else{
                return back()->with('Fail','Sorry! Something went wrong.');
            }

        }catch(Exception $ex){
            $ex->message();
        }
    }
}
