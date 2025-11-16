<?php

namespace App\Http\Controllers\User\News;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class NewsAnnouncements extends Controller
{
    public function index(){
        $NewsData = DB::select('select * from news_master where is_active = ?', [1]);
        return view('User.News.NewsAnnounce',['NewsData'=>$NewsData]);
    }
}
