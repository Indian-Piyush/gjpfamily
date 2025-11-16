@extends('Admin.Layouts.Main')

@section('main')
    <div class="page-heading">
        <h3>Edit State</h3>
    </div>
@foreach ($State as $statedata)

@endforeach
    <section id="addnew" class="section">
        <div class="row">
            <div class="col-12 col-md-12">
                <div class="card">
                    <form action="{{ route('Admin.UpdateState',$statedata->state_id) }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="card-content">
                            <div class="card-body" style="overflow-x: auto;">
                                <div class="row">
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <label class="input-group-text" for="inputGroupSelect01">Country</label>
                                            <select class="choices form-select" name="country">
                                                @foreach ($Country as $cntrydata)
                                                    <option value="{{ $cntrydata->country_id }}" {{ $cntrydata->country_id == $statedata->country_id ? 'Selected' : '' }}>{{ $cntrydata->country_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Edit State</span>
                                            <input type="text" autofocus required class="form-control" name="state" value="{{ $statedata->state_name }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('state'){{ $message }}@enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-2 mb-2">
                                        <div class="form-check">
                                            <div class="checkbox">
                                                @if ($statedata->is_active)
                                                    <input type="checkbox" id="chkactive" name="chkactive" class="form-check-input" checked="">
                                                @else
                                                    <input type="checkbox" id="chkactive" name="chkactive" class="form-check-input">
                                                @endif
                                                <label for="chkactive">Active</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 mb-2">
                                        <div class="form-check">
                                            <div class="checkbox">
                                                @if ($statedata->is_deleted)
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
                                    <a href="{{ url('Admin/Master/State') }}" name="Reset" class="btn btn-primary rounded-pill"
                                    >Back</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
