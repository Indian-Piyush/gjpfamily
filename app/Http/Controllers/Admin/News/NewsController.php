<?php

namespace App\Http\Controllers\Admin\News;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $NewsData = DB::select('select * from news_master');
        return view('Admin.News.News',['NewsData'=>$NewsData]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //dd($request->all());

        if($request->has('chkactive'))
            $active=1;
        else
            $active=0;

        if($request->has('chkdelete'))
            $delete=1;
        else
            $delete=0;

        $SaveNews = DB::insert('insert into news_master (news_title, news_desc, is_active, is_deleted)
        values (?, ?, ?, ?)', [$request->newstitle, $request->newsdesc, $active, $delete]);
        if($SaveNews){
            return back()->with('Success','Data Saved Successfully.');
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
        $NewsData = DB::Table('news_master')->where('news_id','=',$id)->get();
        //dd($FamilyData);
        return view('Admin.News.EditNews',['NewsData'=>$NewsData]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if($request->has('chkactive'))
            $active=1;
        else
            $active=0;

        if($request->has('chkdelete'))
            $delete=1;
        else
            $delete=0;

        $UpdateNews = DB::update('update news_master set news_title = ?, news_desc=?,
        is_active=?, is_deleted=? where news_id = ?', [
            $request->newstitle,
            $request->newsdesc,
            $active,
            $delete,
            $id
        ]);

        if($UpdateNews){
            return redirect('/Admin/News/NewsAnnouncements')->with('Success','Data Updated Successfully.');
        }else{
            return back()->with('Fail','Sorry! Something Went Wrong!')->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //$DeleteNews = DB::delete('delete from news_master where news_id = ?', [$id]);
        $UpdateNews = DB::update('update news_master set is_active=?, is_deleted=?,deleted_at=? where news_id = ?', [
            0,
            1,
            now(),
            $id
        ]);
        if($UpdateNews){
            return back()->with('Success','Data Deleted Successfully.');
        }else{
            return back()->with('Fail','Sorry! Something Went Wrong!');
        }
    }
}
