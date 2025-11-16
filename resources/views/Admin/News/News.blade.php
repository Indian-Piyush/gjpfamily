@extends('Admin.Layouts.Main')

@section('main')
    <div class="page-heading">
        <h3>News & Announcements</h3>
    </div>
    <section id="addnew" class="section">
        <div class="row">
            <div class="col-12 col-md-12">
                <div class="card">
                    <form action="{{ route('Admin.AddNews') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="card-content">
                            <div class="card-body" style="overflow-x: auto;">
                                <div class="row">
                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">News Title</span>
                                            <input type="text" autofocus required class="form-control" name="newstitle" value="{{ old('newstitle') }}">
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
                                            <textarea class="form-control" rows="10" cols="50" name="newsdesc" value="{{ old('newsdesc') }}"></textarea>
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
                                                <input type="checkbox" id="chkactive" name="chkactive" class="form-check-input" checked="">
                                                <label for="chkactive">Active</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 mb-2">
                                        <div class="form-check">
                                            <div class="checkbox">
                                                <input type="checkbox" id="chkdelete" name="chkdelete" class="form-check-input">
                                                <label for="chkdelete">Delete</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="buttons">
                                    <input type="submit" name="Save" class="btn btn-success rounded-pill"
                                        value="ADD DETAILS">
                                    <input type="reset" name="Reset" class="btn btn-primary rounded-pill"
                                        value="RESET">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @if(count($NewsData)>0)
    <section class="section">
        <div class="card">
            <div class="card-header">
                News Details
            </div>
            <div class="card-body" style="overflow-x: auto;">
                <table class="table" id="table1">
                    <thead>
                        <tr>
                            <th style="text-align:center">NO</th>
                            <th style="display:none;">NWID</th>
                            <th>NEWS TITLE</th>
                            <th>NEWS DESCRIPTION</th>
                            <th>STATUS</th>
                            <th style="text-align:center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @csrf
                        @php
                            $i = 0;
                            //dd($getData);
                        @endphp
                        @foreach ($NewsData as $data)
                            <tr>
                                <td align="center">{{ ++$i }}</td>
                                <td style="display:none;">{{ $data->news_id }}</td>
                                <td>{{ $data->news_title }}</td>
                                <td>{{ $data->news_desc }}</td>
                                @if($data->is_active)
                                    <td style="color:green;">Active</td>
                                @else
                                    <td style="color:red;">In Active</td>
                                @endif
                                <td align="center">
                                    <a href="{{ route('Admin.EditNews',$data->news_id) }}" class="badge bg-primary">Edit</a>

                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('Admin.DeleteNews',$data->news_id) }}" class="badge bg-danger">Delete</a>
                                </td>
                            </tr>
                            {{-- @php $i++; @endphp --}}
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endif
@endsection
