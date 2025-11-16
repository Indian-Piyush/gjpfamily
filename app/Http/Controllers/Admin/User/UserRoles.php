<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class UserRoles extends Controller
{
    public function index(){
        $UserRoles = DB::select('select * from user_roles');
        return view('Admin.User.UserRoles',['UserRoles'=>$UserRoles]);
    }

    public function create(Request $request){
        //dd($request->all());
        $request->validate([
            'userrole'=>'required'
        ],[
            'userrole.required' => 'Please Enter User Role'
        ]);

        if($request->has('chkactive')){
            $active=1;
        }else{
            $active=0;
        }

        if($request->has('chkdelete')){
            $delete=1;
        }else{
            $delete=0;
        }

        $RecordCreated = DB::insert('insert into user_roles (userrole_desc,is_active,is_deleted) values (?, ?, ?)',
        [$request->userrole, $active, $delete]);

        if($RecordCreated){
            return back()->with('Success','Data Saved Successfully');
        }else{
            return back()->with('Fail','Sorry! Something went wrong');
        }
    }

    public function edit($id){
        $UserRoles = DB::select('select userrole_id,userrole_desc,is_active,is_deleted from user_roles where userrole_id = ?', [$id]);
        return view('Admin.User.EditUserRoles',['UserRoles'=>$UserRoles]);
    }

    public function update(Request $request,$id){
        //DD($request->all());
        $request->validate([
            'userrole'=>'required'
        ],[
            'userrole.required' => 'Please Enter User Role'
        ]);

        if($request->has('chkactive')){
            $active=1;
        }else{
            $active=0;
        }

        if($request->has('chkdelete')){
            $delete=1;
        }else{
            $delete=0;
        }

        $RecordUpdated = DB::insert('update user_roles set userrole_desc=?,is_active=?,is_deleted=?,updated_at=? where userrole_id=?',
        [$request->userrole, $active, $delete,now(),$id]);

        if($RecordUpdated){
            return redirect('Admin/Master/UserRoles')->with('Success','Data Updated Successfully');
        }else{
            return back()->with('Fail','Sorry! Something went wrong');
        }
    }

    public function destroy($id){
        $RecordDeleted = DB::update('update user_roles set is_active=?,is_deleted = ?, deleted_at=? where userrole_id = ?',
        [0, 1,now(),$id]);

        if($RecordDeleted){
            return back()->with('Success','Record Deleted Successfully');
        }else{
            return back()->with('Fail','Sorry! Something went wrong');
        }
    }
}
