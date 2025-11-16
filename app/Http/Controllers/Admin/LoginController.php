<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Hash;

class LoginController extends Controller
{
    public function index(){
        return view('welcome');
    }

    public function VerifyLogin(Request $request){
        try{
            //dd($request->all());
            $request->validate([
                'username'=>'required',
                'userpass'=>'required|min:5|max:15'
            ],[
                'username.required'=>'Enter User Mobile',
                'userpass.required'=>'Enter User Password'
            ]);

            $user = User::where('mobile','=',$request->username)->first();
            /* $inpass = Hash::make('7600009646');
            dd($inpass); */
            /* dump($inpass);
            dump($user->userpass);
            dump(Hash::check($request->userpass,$user->userpass));
            dump(trim($request->userpass),$user->userpass); */

            //dd($user);
            if(!$user){
                return redirect()->back()->with('Fail','Sorry! Username not found.')->withInput();
            }else{
                if(Hash::check(trim($request->userpass),$user->userpass)){
                    if($user->userrole_id==1){
                        $request->session()->put('UserId',$user->user_id);
                        //$request->session()->put('LoggedUsername',$user->username);
                        return redirect('Admin/Dashboard');
                    }else{
                        $request->session()->put('UserId',$user->user_id);
                        //$request->session()->put('LoggedUsername',$user->username);
                        return redirect('User/Dashboard');
                        //return view('User.Dashboard');
                    }
                }else{
                    return back()->with('Fail','Sorry! Incorrect Password.')->withInput();
                }
            }

        }catch(Exception $ex){
            $ex->message();
        }
    }

    public function logout(){
        try{
            if(session()->has('UserId')){
                session()->pull('UserId');
                //session()->pull('LoggedUsername');
                return redirect('/')->with('Success','Logged Out Successfully');
            }
        }catch(Exception $ex){
            $ex->message();
        }
    }
}
