<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class AdminReports extends Controller
{
    public function FamilyMembersReport(){
        $FamilyMembers = DB::select('select * from family_master order by USER_ID');
        //dd($FamilyMembers);
        return view('Admin.Reports.FamilyMembers',['FamilyMembers'=>$FamilyMembers]);
    }
}
