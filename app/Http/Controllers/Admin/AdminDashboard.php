<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class AdminDashboard extends Controller
{
    public function index(){
        $TotalMembers = DB::select('select count(*) as Members from family_master');
        $TotalFamilies = DB::select('select count(*) as Family from family_master where RELATIONSHIP="FAMILY HEAD"');
        $Users = DB::select('select count(*) as users from family_master where RELATIONSHIP="FAMILY HEAD"');
        $UserMaster = DB::select('select count(*) as usersmaster from users where is_active=1');
        return view('Admin.Dashboard',['TotalMembers'=>$TotalMembers,'TotalFamilies'=>$TotalFamilies,'Users'=>$Users,'UserMaster'=>$UserMaster]);
    }
}
