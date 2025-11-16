@extends('Admin.Layouts.Main')

@section('main')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Family Members Details</h3>
            </div>
            {{-- <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('Admin.Dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Payment Gateway</li>
                    </ol>
                </nav>
            </div> --}}
        </div>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-12 col-md-12">
                @if (Session::get('Success'))
                    <div class="alert alert-success">
                        {{ Session::get('Success') }}
                    </div>
                @endif
                @if (Session::get('Fail'))
                    <div class="alert alert-danger">
                        {{ Session::get('Fail') }}
                    </div>
                @endif
            </div>
        </div>
    </section>
    @php
        $getData = [];
        $payMode = [];
        foreach ($FamilyData as $data) {
            # code...
        }
    @endphp

    <section id="addnew" class="section">
        <div class="row">
            <div class="col-12 col-md-12">
                <div class="card">
                    <form action="{{ route('Admin.UpdateFamilyMembers',$data->FAMILY_ID) }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="card-content">
                            <div class="card-body" style="overflow-x: auto;">
                                <div class="row">
                                    <div class="col-md-5 mb-2">
                                        <div class="input-group mb-2">
                                            <label class="input-group-text" for="inputGroupSelect01">Relationship</label>
                                            <select class="choices form-select" name="relation">
                                                <option value="FAMILY HEAD">FAMILY HEAD</option>
                                                <option value="FATHER">FATHER</option>
                                                <option value="MOTHER">MOTHER</option>
                                                <option value="BROTHER">BROTHER</option>
                                                <option value="SISTER">SISTER</option>
                                                <option value="SON">SON</option>
                                                <option value="DAUGHTER">DAUGHTER</option>
                                                <option value="DAUGHTER IN LAW">DAUGHTER IN LAW</option>
                                                <option value="GRAND SON">GRAND SON</option>
                                                <option value="GRAND DAUGHTER">GRAND DAUGHTER</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">First Name</span>
                                            <input type="text" autofocus required class="form-control" name="firstname" value="{{ $data->FIRST_NAME }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('firstname'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Middle Name</span>
                                            <input type="text" class="form-control" name="middlename" value="{{ $data->MIDDLE_NAME }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('middlename'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Last Name</span>
                                            <input type="text" required class="form-control" name="lastname" value="{{ $data->LAST_NAME }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('lastname'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Family Name</span>
                                            <input type="text" class="form-control" name="familyname" value="{{ $data->FAMILY_NAME }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('familyname'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Birth Date</span>
                                            <input type="date" required class="form-control" name="birthdate" value="{{ $data->BIRTH_DATE }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('birthdate'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-md-4 mb-2">
                                        <div class="input-group mb-2">
                                            <label class="input-group-text" for="inputGroupSelect01">Gender</label>
                                            <select class="choices form-select" name="gender">
                                                <option value="MALE" selected>MALE</option>
                                                <option value="FEMALE">FEMALE</option>
                                                <option value="TRANSGENDER">TRANSGENDER</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-2">
                                        <div class="input-group mb-2">
                                            <label class="input-group-text" for="inputGroupSelect01">Marital Status</label>
                                            <select class="choices form-select" name="maritalstatus">
                                                <option value="MARRIED" selected>MARRIED</option>
                                                <option value="SINGLE">SINGLE</option>
                                                <option value="DIVORCED">DIVORCED</option>
                                                <option value="SEPARATED">SEPARATED</option>
                                                <option value="OTHER">OTHER</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Education</span>
                                            <input type="text" class="form-control" name="education" value="{{ $data->EDUCATION }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('education'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Occupation</span>
                                            <input type="text" class="form-control" name="occupation" value="{{ $data->OCCUPATION }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('occupation'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    {{-- <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Occupation Address</span>
                                            <input type="text" class="form-control" name="occuaddress" value="{{ $data->OCCU_ADDRESS }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('occuaddress'){{ $message }}@enderror
                                        </span>
                                    </div> --}}

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Address 1</span>
                                            <input type="text" required class="form-control" name="address1" value="{{ $data->ADDRESS1 }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('address1'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Address 2</span>
                                            <input type="text" required class="form-control" name="address2" value="{{ $data->ADDRESS2 }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('address2'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Address 3</span>
                                            <input type="text" class="form-control" name="address3" value="{{ $data->ADDRESS3 }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('address3'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Email Id.</span>
                                            <input type="email" class="form-control" name="emailid" value="{{ $data->EMAIL_ID }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('emailid'){{ $message }}@enderror
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Country</span>
                                            <input type="text" required class="form-control" name="country" value="INDIA" value="{{ $data->COUNTRY }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('country'){{ $message }}@enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">State</span>
                                            <input type="text" required class="form-control" name="state" value="{{ $data->STATE }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('state'){{ $message }}@enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">City</span>
                                            <input type="text" required class="form-control" name="city" value="{{ $data->CITY }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('city'){{ $message }}@enderror
                                        </span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Pincode</span>
                                            <input type="text" required class="form-control" name="pincode" value="{{ $data->PINCODE }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('pincode'){{ $message }}@enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Contact No.</span>
                                            <input type="text" class="form-control" name="contactno" value="{{ $data->CONTACT_NO }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('contactno'){{ $message }}@enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Mobile No.</span>
                                            <input type="text" required class="form-control" name="mobileno" value="{{ $data->MOBILE_NO }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('mobileno'){{ $message }}@enderror
                                        </span>
                                    </div>
                                </div>

                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="buttons">
                                    <input type="submit" name="SaveSlider" class="btn btn-success rounded-pill"
                                        value="UPDATE">
                                    {{-- <input type="reset" name="ResetImage" class="btn btn-primary rounded-pill"
                                        value="RESET"> --}}
                                    <a href="{{ url('/Admin/FamilyMembers') }}" class="btn btn-primary rounded-pill"
                                    value="BACK">BACK</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
