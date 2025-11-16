<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class CountryController extends Controller
{
    public function index(){
        $Country = DB::select('select * from country_master');
        return view('Admin.Master.Country',['Country'=>$Country]);
    }

    public function create(Request $request){
        //dd($request->all());
        $request->validate([
            'country'=>'required'
        ],[
            'country.required' => 'Please Enter Country'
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

        $RecordCreated = DB::insert('insert into country_master (country_name,is_active,is_deleted) values (?, ?, ?)',
        [$request->country, $active, $delete]);

        if($RecordCreated){
            return back()->with('Success','Data Saved Successfully');
        }else{
            return back()->with('Fail','Sorry! Something went wrong');
        }
    }

    public function edit($id){
        $Country = DB::select('select country_id,country_name,is_active,is_deleted from country_master where country_id = ?', [$id]);
        return view('Admin.Master.EditCountry',['Country'=>$Country]);
    }

    public function update(Request $request,$id){
        //DD($request->all());
        $request->validate([
            'country'=>'required'
        ],[
            'country.required' => 'Please Enter Country'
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

        $RecordUpdated = DB::update('update country_master set country_name=?,is_active=?,is_deleted=?,updated_at=? where country_id=?',
        [$request->country, $active, $delete,now(),$id]);

        if($RecordUpdated){
            return redirect('Admin/Master/Country')->with('Success','Data Updated Successfully');
        }else{
            return back()->with('Fail','Sorry! Something went wrong');
        }
    }

    public function destroy($id){
        $RecordDeleted = DB::update('update country_master set is_active=?,is_deleted = ?, deleted_at=? where country_id = ?',
        [0, 1,now(),$id]);

        if($RecordDeleted){
            return back()->with('Success','Record Deleted Successfully');
        }else{
            return back()->with('Fail','Sorry! Something went wrong');
        }
    }
}
