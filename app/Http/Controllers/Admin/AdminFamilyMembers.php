<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class AdminFamilyMembers extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $FamilyMembers = DB::select('select * from family_master order by USER_ID');
        //$FamilyMembers = DB::select('SELECT * FROM family_master where RELATIONSHIP=?',['FAMILY HEAD']);
        $FData = [];
        return view('Admin.FamilyMembers',['FamilyMembers'=>$FamilyMembers,'FData'=>$FData]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function ViewFamilyData(string $id)
    {
        $FData = DB::Table('family_master')->where('USER_ID','=',$id)->get();
        //dd($FData);
        return view('Admin.FamilyMembers',['FData'=>$FData]);
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //$FamilyData = DB::select('SELECT * FROM FAMILY_MASTER WHERE FAMILY_ID=?',[$id]);
        $FamilyData = DB::Table('family_master')->where('FAMILY_ID','=',$id)->get();
        //dd($FamilyData);
        return view('Admin.EditFamilyMembers',['FamilyData'=>$FamilyData]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //DD($request->all());
        $request->validate([
            'firstname'=>'required',
            'lastname'=>'required',
            'birthdate'=>'required',
            'address1'=>'required',
            'address2'=>'required',
            'state'=>'required',
            'city'=>'required',
            'pincode'=>'required',
            'mobileno'=>'required|min:10|max:10',
            //'email'=>'required|email|unique:family_master'
        ],[
            'firstname.required' => 'First Name Required',
            'lastname.required' => 'Last Name Required',
            'birthdate.required' => 'Birthdate Required',
            'address1.required' => 'Address 1 Required',
            'address2.required' => 'Address 2 Required',
            'state.required' => 'State Name Required',
            'city.required' => 'City Name Required',
            'pincode.required' => 'City Pincode Required',
            'mobileno.required' => '10 Digit Mobile Number Required',
            //'email.required' => 'Email id required',
        ]);

        $FamilyData = DB::statement('Call SP_UPDATEFAMILYDATA(?,?,?,?,?,?,?,?,?,?,?,?,
        ?,?,?,?,?,?,?,?,?,?)',array(
            $id,
            strtoupper($request->relation),
            strtoupper($request->firstname),
            strtoupper($request->middlename),
            strtoupper($request->lastname),
            strtoupper($request->familyname),
            strtoupper($request->birthdate),
            strtoupper($request->gender),
            strtoupper($request->maritalstatus),
            strtoupper($request->education),
            strtoupper($request->occuaddress),
            strtoupper($request->occupation),
            strtoupper($request->address1),
            strtoupper($request->address2),
            strtoupper($request->address3),
            strtoupper($request->country),
            strtoupper($request->state),
            strtoupper($request->city),
            $request->pincode,
            $request->contactno,
            $request->mobileno,
            strtoupper($request->emailid)
        ));

        //dd($FamilyData);

        if($FamilyData){
            return redirect('/Admin/FamilyMembers')->with('Success','Family Member Details Updated Successfully.');
        }else{
            return back()->with('Fail','Sorry! Something Went Wrong!')->withInput();
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $FamilyData = DB::delete('delete from family_master where family_id = ?', [$id]);
        if($FamilyData == 1){
            return back()->with('Success','Family Member Details Deleted Successfully.');
        }else{
            return back()->with('Fail','Sorry! Something Went Wrong!')->withInput();
        }
    }
}
