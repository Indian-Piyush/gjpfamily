@extends('Admin.Layouts.Main')

@section('main')
    <div class="page-heading">
        <h3>State Master</h3>
    </div>
    <section id="addnew" class="section">
        <div class="row">
            <div class="col-12 col-md-12">
                <div class="card">
                    <form action="{{ route('Admin.SaveState') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="card-content">
                            <div class="card-body" style="overflow-x: auto;">
                                <div class="row">
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <label class="input-group-text" for="inputGroupSelect01">Country</label>
                                            <select class="choices form-select" name="country">
                                                @foreach ($Country as $cntrydata)
                                                    <option value="{{ $cntrydata->country_id }}">{{ $cntrydata->country_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Add State</span>
                                            <input type="text" autofocus required class="form-control" name="state" value="{{ old('state') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('state'){{ $message }}@enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-2 mb-2">
                                        <div class="form-check">
                                            <div class="checkbox">
                                                <input type="checkbox" id="chkactive" name="chkactive" class="form-check-input" checked="">
                                                <label for="chkactive">Active</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 mb-2">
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


    @if(count($State)>0)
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
                            <th style="display:none;">SID</th>
                            <th>COUNTRY</th>
                            <th>STATE</th>
                            <th>ACTIVE STATUS</th>
                            <th>DELETED</th>
                            <th style="text-align:center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @csrf
                        @php
                            $i = 0;
                        @endphp
                        @foreach ($State as $data)
                            <tr>
                                <td align="center">{{ ++$i }}</td>
                                <td style="display:none;">{{ $data->state_id }}</td>
                                <td>{{ $data->country_name }}</td>
                                <td>{{ $data->state_name }}</td>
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
                                    <a href="{{ route('Admin.EditState',$data->state_id) }}" class="badge bg-primary">Edit</a>

                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('Admin.DeleteState',$data->state_id) }}" class="badge bg-danger">Delete</a>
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
