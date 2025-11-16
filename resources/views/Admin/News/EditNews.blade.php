@extends('Admin.Layouts.Main')

@section('main')
    <div class="page-heading">
        <h3>News & Announcements</h3>
    </div>
    @foreach ($NewsData as $data)

    @endforeach
    <section id="addnew" class="section">
        <div class="row">
            <div class="col-12 col-md-12">
                <div class="card">
                    <form action="{{ route('Admin.UpdateNews',$data->news_id) }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="card-content">
                            <div class="card-body" style="overflow-x: auto;">
                                <div class="row">
                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">News Title</span>
                                            <input type="text" autofocus required class="form-control" name="newstitle" value="{{ $data->news_title }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('newstitle'){{ $message }}@enderror
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">News Description</span>
                                            <textarea class="form-control" rows="10" cols="50" name="newsdesc">{{ $data->news_desc }}</textarea>
                                        </div>
                                        <span class="text-danger">
                                            @error('newsdesc'){{ $message }}@enderror
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3 mb-2">
                                        <div class="form-check">
                                            <div class="checkbox">
                                                @if ($data->is_active)
                                                    <input type="checkbox" id="chkactive" name="chkactive" class="form-check-input" checked="">
                                                @else
                                                    <input type="checkbox" id="chkactive" name="chkactive" class="form-check-input">
                                                @endif
                                                <label for="chkactive">Active</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 mb-2">
                                        <div class="form-check">
                                            <div class="checkbox">
                                                @if ($data->is_deleted)
                                                    <input type="checkbox" id="chkdelete" name="chkdelete" class="form-check-input" checked="">
                                                @else
                                                    <input type="checkbox" id="chkdelete" name="chkdelete" class="form-check-input">
                                                @endif
                                                <label for="chkdelete">Delete</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="buttons">
                                    <input type="submit" name="Update" class="btn btn-success rounded-pill"
                                        value="UPDATE DETAILS">
                                        <a href="{{ url('Admin/News/NewsAnnouncements') }}" class="btn btn-primary rounded-pill"
                                        value="BACK">BACK</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


@endsection
