<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Session;

class FamilyDetails extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$userid = Session::get('UserId');
        $FamilyData = DB::Table('family_master')->where('USER_ID','=',Session::get('UserId'))->get();
        //dump($FamilyData);
        return view('User.FamilyDetails',['FamilyData'=>$FamilyData]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //dd($request->all());
        /* $request->validate([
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
        ]); */

        $userid = Session::get('UserId');
        //dd($userid);
        $pid = DB::select('Select max(PERSON_ID) AS PERSON_ID from family_master where USER_ID=?',[$userid]);
        //dd($pid[0]->PERSON_ID + 1);
        if(empty($pid[0]->PERSON_ID)){
            $personid = 1;
        }else{
            $personid = $pid[0]->PERSON_ID + 1;
        }

        $FamilyData = DB::insert("
                    INSERT INTO FAMILY_MASTER 
                    (
                        USER_ID,
                        PERSON_ID,
                        RELATIONSHIP,
                        FIRST_NAME,
                        MIDDLE_NAME,
                        LAST_NAME,
                        FAMILY_NAME,
                        BIRTH_DATE,
                        GENDER,
                        MARITAL_STATUS,
                        EDUCATION,
                        RESULT,
                        OCCUPATION,
                        ADDRESS1,
                        ADDRESS2,
                        ADDRESS3,
                        COUNTRY,
                        STATE,
                        CITY,
                        PINCODE,
                        CONTACT_NO,
                        MOBILE_NO,
                        EMAIL_ID
                    )
                    VALUES (
                        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                    )
                ", [
                    $userid,
                    $personid,
                    strtoupper($request->relation),
                    strtoupper($request->firstname),
                    strtoupper($request->middlename),
                    strtoupper($request->lastname),
                    strtoupper($request->familyname),
                    $request->birthdate,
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
                ]);

        /* $FamilyData = "
            INSERT INTO FAMILY_MASTER 
                (	USER_ID,
                    PERSON_ID,
                    RELATIONSHIP,
                    FIRST_NAME,
                    MIDDLE_NAME,
                    LAST_NAME,
                    FAMILY_NAME,
                    BIRTH_DATE,
                    GENDER,
                    MARITAL_STATUS,
                    EDUCATION,
                    RESULT,
                    OCCUPATION,
                    ADDRESS1,
                    ADDRESS2,
                    ADDRESS3,
                    COUNTRY,
                    STATE,
                    CITY,
                    PINCODE,
                    CONTACT_NO,
                    MOBILE_NO,
                    EMAIL_ID
                )
                VALUES
                (	$userid,
                    $personid,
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
                )
                "; */
        /* $FamilyData = DB::statement('Call SP_SAVEFAMILYDATA(?,?,?,?,?,?,?,?,?,?,?,?,
        ?,?,?,?,?,?,?,?,?,?,?)',array(
            Session::get('UserId'),
            $personid,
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
        )); */

        //dd($FamilyData);

        if($FamilyData){
            return back()->with('Success','Family Member Details Added Successfully.');
        }else{
            return back()->with('Fail','Sorry! Something Went Wrong!')->withInput();
        }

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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //$FamilyData = DB::select('SELECT * FROM FAMILY_MASTER WHERE FAMILY_ID=?',[$id]);
        $FamilyData = DB::Table('family_master')->where('FAMILY_ID','=',$id)->get();
        //dd($FamilyData);
        return view('User.EditFamilyDetails',['FamilyData'=>$FamilyData]);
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
            return redirect('/User/FamilyDetails')->with('Success','Family Member Details Updated Successfully.');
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
