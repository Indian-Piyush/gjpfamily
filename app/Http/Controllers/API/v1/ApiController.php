<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\user;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use DB;

class ApiController extends Controller
{
    //V1-REGISTER API (POST)
    public function Register(Request $request){

        //Data Validation
        $request->validate([
            "mobile"=> "required|max:10|min:10|unique:users",
            "email" => "required|email|unique:users",
            "password"=> "required|min:8|max:10|confirmed"
        ]);


        /* $user = User::create([
            "userrole_id" => '2',
            "mobile" => $request->mobile,
            "email" => $request->email,
            "userpass" => Hash::make($request->password)
        ]); */

        $users = new User;
        $users->userrole_id = 2;
        $users->mobile=$request->mobile;
        $users->email=$request->email;
        $users->userpass=Hash::make($request->password);
        $token = $users->createToken('EVKKG_TOKEN')->accessToken;
        $RecordSaved = $users->save();

        if($RecordSaved){
            return response()->json([
                "Status" => true,
                "Token" => $token,
                "Message" => "User Registration Successful"
            ]);
        }
    }

    //V1-LOGIN API (POST)
    public function Login(Request $request)
    {
        //dd($request->all());
        //Data Validation
        $request->validate([
            "mobile"=> "required|max:10|min:10",
            "password"=> "required|min:8|max:10",
        ]);

        $user = User::where('mobile','=',$request->mobile)
                    //->where('email','=',$request->email)
                    ->first();
        //dd($user);
        if(!$user){
            return response ([
                'status' => false,
                'message' => 'Sorry! User Details Not Found.',
            ], 404);
        }else{
            if(Hash::check(trim($request->password),$user->userpass) /*Hash::check($value, $hashedValue)*/){
                $data = User::select('user_id','userrole_id','mobile', 'email')->where('mobile','=',$request->mobile)->first();
                if($user->userrole_id==1){
                    $token = $user->createToken('ADMIN_TOKEN')->accessToken;
                    return response ([
                        'status' => true,
                        'token' => $token,
                        'message' => 'Admin Login Success.',
                        'data' => [
                            'user' => $data->toArray(),
                        ]
                    ], 200);
                }else{
                    $token = $user->createToken('USER_TOKEN')->accessToken;
                    return response ([
                        'status' => true,
                        'token' => $token,
                        'message' => 'Registered User Login Success.',
                        'data' => [
                            'user' => $data->toArray(),
                        ]
                    ], 200);
                }
            }else{
                return response ([
                    'status' => false,
                    'message' => 'Sorry! Invalid Password Entered.',
                ], 404);
            }
        }

        /* //Checking User Login
        if(Auth::attempt([
            'mobile' => $request->mobile,
            'password' => $request->password
        ])){
            //User Exist
            $user = Auth::user();
            $token = $user->createToken('EVKKG_TOKEN')->accessToken;
            return response()->json([
                "Status" => true,
                "Message" => "User logged in successfully",
                "Token" => $token
            ]);

        }else{
            return response()->json([
                "Status" => false,
                "Message" => "Invalid Login Details"
            ]);
        } */

    }

    //V1-GETUSER BY ID (GET)
    public function GetUser($id){
        try{
            $user = User::select('user_id','mobile','email')->where('user_id','=',$id)
                    ->first();
            if(!$user){
                return response ([
                    'status' => false,
                    'message' => 'Sorry! User Details Not Found.'
                ], 404);
            }else{
                return response ([
                    'status' => true,
                    'message' => 'User Details Found.',
                    'data' => [
                        'user' => $user->toArray(),
                    ]
                ], 200);
            }
        }catch(Exception $ex){
            $ex->message();
        }
    }

    //V1-GETNEWS (GET)
    public function GetNews(){
        $NewsData = DB::select('select news_id,news_title,news_desc from news_master where is_active=?',[1]);
        if($NewsData){
            return response ([
                'status' => true,
                'message' => 'News Details Found',
                'data' => [
                    'news' => $NewsData//->toArray(),
                ]
            ], 200);
        }else{
            return response ([
                'status' => false,
                'message' => 'No Any News Details Found.'
            ], 404);
        }
    }

    //V1-GETFAMILY MEMBER LIST (GET)
    public function GetMemberList(){
        $FamilyData = DB::select('select * from family_master');
        if($FamilyData){
            return response ([
                'status' => true,
                'message' => 'Members Details Found',
                'data' => [
                    'news' => $FamilyData//->toArray(),
                ]
            ], 200);
        }else{
            return response ([
                'status' => false,
                'message' => 'No Any Members Details Found.'
            ], 404);
        }
    }

    //V1-DELETE FAMILY MEMBER LIST BY ID (DELETE)
    public function DeleteMember($id){
        try{
            $deleteMember = DB::delete('delete from family_master where family_id = ?',[$id]);
            if(!$deleteMember){
                return response ([
                    'status' => false,
                    'message' => 'Sorry! Family member details not found.'
                ], 404);
            }else{
                return response ([
                    'status' => true,
                    'message' => 'Family Member Details Deleted Successfully.'
                ], 200);
            }
        }catch(Exception $ex){
            $ex->message();
        }

    }

    //V1-ADD MEMBER API (POST)
    public function AddMember(Request $request){
        $user_id = Auth::user()->user_id;
        //dd($user_id);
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



        $pid = DB::select('Select max(PERSON_ID) AS PERSON_ID from family_master where USER_ID=?',[$user_id]);
        //dd($pid[0]->PERSON_ID + 1);
        if(empty($pid[0]->PERSON_ID)){
            $personid = 1;
        }else{
            $personid = $pid[0]->PERSON_ID + 1;
        }
        //dd($personid);

        $FamilyData = DB::statement('Call SP_SAVEFAMILYDATA(?,?,?,?,?,?,?,?,?,?,?,?,
        ?,?,?,?,?,?,?,?,?,?,?)',array(
            $user_id,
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
        ));

        if($FamilyData){
            return response ([
                'status' => true,
                'message' => 'Family Members Details Added Successfully',
                /* 'data' => [
                    'FamilyMembers' => $FamilyData//->toArray(),
                ] */
            ], 200);
        }else{
            return response ([
                'status' => false,
                'message' => 'Sorry! Something went wrong.'
            ], 404);
        }
    }

    //V1-UPDATE MEMBER API (PUT)
    public function EditMember(Request $request,$id){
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

        if($FamilyData){
            return response ([
                'status' => true,
                'message' => 'Family Members Details Updated Successfully',
                'data' => [
                    'FamilyMembers' => $FamilyData//->toArray(),
                ]
            ], 200);
        }else{
            return response ([
                'status' => false,
                'message' => 'Sorry! No Data Found.'
            ], 404);
        }
    }

    //V1-LOGOUT CURRENT USER (GET)
    public function Logout(){
        auth()->user()->token()->revoke();
        return response()->json([
            "Status" => true,
            "Message" => "User logged out successfully"
        ]);
    }


}
