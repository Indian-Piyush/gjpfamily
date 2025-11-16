<?php

namespace App\Http\Controllers\APIController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\User;
use Hash;
use Auth;
use Laravel\Sanctum\HasApiTokens;

class ApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function CheckUser(Request $request){
        try{
           /*  $request->validate([
                'mobile'=>'required',
                'password'=>'required|min:5|max:10'
            ],[
                'mobile.required'=>'Enter User Mobile',
                'password.required'=>'Enter User Password'
            ]); */
            //$inpass = Hash::make($request->password);

            $user = User::where('mobile','=',$request->mobile)
                    ->where('email','=',$request->email)
                    ->first();
            //dd($inpass);
            if(!$user){
                /* return response()->json([
                    'data' => 'Sorry! User Details Not Found'
                ], 404); */
                /* $response = [
                    'success' => false,
                    'data'    => 'Sorry! User Details Not Found.',
                    //'message' => $message,
                ];
                return response()->json($response, 404); */
                //return response()->json(['success' => false,'data' => 'Sorry! User Details Not Found.'], 404);
                //$data=[];
                return response ([
                    'success' => false,
                    'message' => 'Sorry! User Details Not Found.',
                    /* 'data' => [
                        'user' => $data,
                    ] */
                ], 404);
                //return response()->json($response, 404);
            }else{
                if(Hash::check($request->password,$user->userpass)){
                    $data = User::select('user_id','mobile', 'email')->where('mobile','=',$request->mobile)
                        ->where('email','=',$request->email)->get();
                    //dd($data);
                    /* $success['token'] =  $data->createToken('MyApp')->accessToken;
                    dd($success); */
                    if($user->userrole_id==1){
                        //return response()->json($data->toArray(),200);
                        //$request->session()->put('UserId',$user->user_id);
                        $user_token['token'] = $user->createToken('appToken')->accessToken;
                        return response ([
                            'success' => true,
                            'token' => $user_token,
                            'message' => 'Admin Login Success.',
                            'data' => [
                                'user' => $data->toArray(),
                            ]
                        ], 200);

                        //return response()->json(['success' => true,'data' => 'Admin User Login Success.'], 200);
                    }else{
                        //$request->session()->put('UserId',$user->user_id);
                        $user_token['token'] = $user->createToken('appToken')->accessToken;
                        return response ([
                            'success' => true,
                            'token' => $user_token,
                            'message' => 'Registered User Login Success.',
                            'data' => [
                                'user' => $data->toArray(),
                            ]
                        ], 200);
                        //return response()->json($response, 200);
                        //return response()->json(['data' => 'Registered User Login Success.'], 200);
                        //return response()->json(['success' => true,'data' => 'Registered User Login Success.'], 200);
                    }
                }else{
                    /* return response()->json([
                        'data' => 'Sorry! Invalid Password Entered'
                    ], 404); */
                    /* $response = [
                        'success' => false,
                        'data'    => 'Sorry! Invalid Password Entered.',
                        //'message' => $message,
                    ];
                    return response()->json($response, 404); */
                    //return response()->json(['success' => false,'data' => 'Sorry! Invalid Password Entered.'], 404);
                    //$data=[];
                    return response ([
                        'success' => false,
                        'message' => 'Sorry! Invalid Password Entered.',
                        /* 'data' => [
                            'user' => $data,
                        ] */
                    ], 404);
                    //return response()->json($response, 404);
                }
            }

        }catch(Exception $ex){
            $ex->message();
        }

    }

    public function Register(Request $request){
        try{
            //dd($request->all());
            $request->validate([
                'email'=>'required|email|unique:users',
                'mobile'=>'required|min:10|max:10|unique:users',
                'userpass'=>'required|min:5|max:10',
            ],[
                'email.required' => 'Email id required',
                'mobile.required' => 'Mobile no. required and must be 10 digits',
                'userpass.required' => 'Password length should be 5 to 10',
            ]);

            $users = new User;
            $users->userrole_id = 2;
            $users->mobile=$request->mobile;
            $users->email=$request->email;
            $users->userpass=Hash::make($request->userpass);
            $user_token['token'] = $user->createToken('appToken')->accessToken;
            $RecordSaved = $users->save();


            if($RecordSaved){
                return response ([
                    'success' => true,
                    'message' => 'User Registered Successfully.',
                    'token' => $user_token,
                ], 200);
                //return response()->json($response, 200);
            }else{
                return response ([
                    'success' => false,
                    'message' => 'Sorry! Something went wrong.',
                ], 404);
                //return response()->json($response, 404);
            }

        }catch(Exception $ex){
            $ex->message();
        }
    }

    public function GetUser($id){
        try{
            $user = User::select('user_id','mobile','email')->where('user_id','=',$id)
                    ->first();
            if(!$user){
                return response ([
                    'success' => false,
                    'message' => 'Sorry! User Details Not Found.'
                ], 404);
                //return response()->json($response, 404);
            }else{
                return response ([
                    'success' => true,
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

    public function GetNews(){
        $NewsData = DB::select('select news_id,news_title,news_desc from news_master where is_active=?',[1]);
        if($NewsData){
            return response ([
                'success' => true,
                'message' => 'News Details Found',
                'data' => [
                    'news' => $NewsData//->toArray(),
                ]
            ], 200);
            //return response()->json($response, 200);
        }else{
            return response ([
                'success' => false,
                'message' => 'No Any News Details Found.'
            ], 404);
            //return response()->json($response, 404);
        }
    }

    public function GetMemberList(){
        $FamilyData = DB::select('select * from family_master');
        if($FamilyData){
            return response ([
                'success' => true,
                'message' => 'Members Details Found',
                'data' => [
                    'news' => $FamilyData//->toArray(),
                ]
            ], 200);
            //return response()->json($response, 200);
        }else{
            return response ([
                'success' => false,
                'message' => 'No Any Members Details Found.'
            ], 404);
            //return response()->json($response, 404);
        }
    }

    public function DeleteMember($id){
        try{
            $deleteMember = DB::delete('delete from family_master where family_id = ?',[$id]);
            if(!$deleteMember){
                return response ([
                    'success' => false,
                    'message' => 'Sorry! Family member details not found.'
                ], 404);
            }else{
                return response ([
                    'success' => true,
                    'message' => 'Family Member Details Deleted Successfully.'
                ], 200);
            }
        }catch(Exception $ex){
            $ex->message();
        }

    }

    public function AddMember(Request $request){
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

        $pid = DB::select('Select max(PERSON_ID) AS PERSON_ID from family_master where USER_ID=?',[Session::get('UserId')]);
        //dd($pid[0]->PERSON_ID + 1);
        if(empty($pid[0]->PERSON_ID)){
            $personid = 1;
        }else{
            $personid = $pid[0]->PERSON_ID + 1;
        }

        $FamilyData = DB::statement('Call SP_SAVEFAMILYDATA(?,?,?,?,?,?,?,?,?,?,?,?,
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
        ));

        //dd($FamilyData);

        if($FamilyData){
            return back()->with('Success','Family Member Details Added Successfully.');
        }else{
            return back()->with('Fail','Sorry! Something Went Wrong!')->withInput();
        }

    }
}
