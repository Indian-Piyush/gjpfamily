@extends('Admin.Layouts.Main')

@section('main')
    <div class="page-heading">
        <h3>Country Master</h3>
    </div>
    <section id="addnew" class="section">
        <div class="row">
            <div class="col-12 col-md-12">
                <div class="card">
                    <form action="{{ route('Admin.SaveCountry') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="card-content">
                            <div class="card-body" style="overflow-x: auto;">
                                <div class="row">
                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Add New Country</span>
                                            <input type="text" autofocus required class="form-control" name="country" value="{{ old('country') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('country'){{ $message }}@enderror
                                        </span>
                                    </div>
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
                                        value="SAVE">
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


    @if(count($Country)>0)
    <section class="section">
        <div class="card">{{--
            <div class="card-header">
                User Roles Details
            </div> --}}
            <div class="card-body" style="overflow-x: auto;">
                <table class="table" id="table1">
                    <thead>
                        <tr>
                            <th style="text-align:center">NO</th>
                            <th style="display:none;">CID</th>
                            <th>COUNTRY</th>
                            <th>ACTIVE STATUS</th>
                            <th>DELETED</th>
                            <th style="text-align:center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @csrf
                        @php
                            $i = 0;
                            //dd($UserRoles);
                        @endphp
                        @foreach ($Country as $data)
                            <tr>
                                <td align="center">{{ ++$i }}</td>
                                <td style="display:none;">{{ $data->country_id }}</td>
                                <td>{{ $data->country_name }}</td>
                                @if($data->is_active)
                                    <td style="color:green;">Active</td>
                                @else
                                    <td style="color:red;">In Active</td>
                                @endif
                                @if($data->is_deleted)
                                    <td style="color:red;">Yes</td>
                                @else
                                    <td style="color:green;">No</td>
                                @endif
                                <td align="center">
                                    <a href="{{ route('Admin.EditCountry',$data->country_id) }}" class="badge bg-primary">Edit</a>

                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('Admin.DeleteCountry',$data->country_id) }}" class="badge bg-danger">Delete</a>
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
