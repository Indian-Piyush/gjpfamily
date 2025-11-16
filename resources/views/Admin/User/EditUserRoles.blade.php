@extends('Admin.Layouts.Main')

@section('main')
    <div class="page-heading">
        <h3>User Roles</h3>
    </div>
@foreach ($UserRoles as $data)

@endforeach
    <section id="addnew" class="section">
        <div class="row">
            <div class="col-12 col-md-12">
                <div class="card">
                    <form action="{{ route('Admin.User.UpdateUserRoles',$data->userrole_id) }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="card-content">
                            <div class="card-body" style="overflow-x: auto;">
                                <div class="row">
                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Add New User Role</span>
                                            <input type="text" autofocus required class="form-control" name="userrole" value="{{ $data->userrole_desc }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('userrole'){{ $message }}@enderror
                                        </span>
                                    </div>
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
                                    <input type="submit" name="Save" class="btn btn-success rounded-pill"
                                        value="UPDATE">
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
@endsection
