<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class StateController extends Controller
{
    public function index(){
        $Country = DB::select('select * from country_master where is_active=? and is_deleted=? order by country_name',[1,0]);
        $State = DB::select('select s.*,c.* from state_master s, country_master c where c.country_id=s.country_id order by c.country_name,s.country_id,s.state_name');
        return view('Admin.Master.State',['Country'=>$Country,'State'=>$State]);
    }

    public function create(Request $request){
        //dd($request->all());
        $request->validate([
            'state'=>'required'
        ],[
            'state.required' => 'Please Enter State'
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

        $RecordCreated = DB::insert('insert into state_master (country_id,state_name,is_active,is_deleted) values (?, ?, ?, ?)',
        [$request->country,$request->state, $active, $delete]);

        if($RecordCreated){
            return back()->with('Success','Data Saved Successfully');
        }else{
            return back()->with('Fail','Sorry! Something went wrong');
        }
    }

    public function edit($id){
        $Country = DB::select('select * from country_master where is_active = ? order by country_name', [1]);
        $State = DB::select('select s.state_id,c.country_id,c.country_name,s.state_name,s.is_active,s.is_deleted from
        country_master c,state_master s where s.country_id=c.country_id and s.state_id=?',[$id]);

        return view('Admin.Master.EditState',['State'=>$State,'Country'=>$Country]);
    }

    public function update(Request $request,$id){
        //DD($request->all());
        $request->validate([
            'state'=>'required'
        ],[
            'state.required' => 'Please Enter State'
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

        $RecordUpdated = DB::update('update state_master set country_id=?, state_name=?,is_active=?,is_deleted=?,updated_at=? where state_id=?',
        [$request->country,$request->state, $active, $delete,now(),$id]);

        if($RecordUpdated){
            return redirect('Admin/Master/State')->with('Success','Data Updated Successfully');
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
