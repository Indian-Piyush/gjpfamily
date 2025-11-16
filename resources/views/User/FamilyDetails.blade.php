@extends('User.Layouts.Main')

@section('main')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Add Family Members Details</h3>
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
    @endphp

    <section id="addnew" class="section">
        <div class="row">
            <div class="col-12 col-md-12">
                <div class="card">
                    <form action="{{ route('User.SaveFamily') }}" method="post" enctype="multipart/form-data">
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
                                                <option value="WIFE">WIFE</option>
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
                                            <input type="text" autofocus required class="form-control" name="firstname" value="{{ old('firstname') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('firstname'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Middle Name</span>
                                            <input type="text" class="form-control" name="middlename" value="{{ old('middlename') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('middlename'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Last Name</span>
                                            <input type="text" required class="form-control" name="lastname" value="{{ old('lastname') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('lastname'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Family Name</span>
                                            <input type="text" class="form-control" name="familyname" value="{{ old('familyname') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('familyname'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Birth Date</span>
                                            <input type="date" required class="form-control" name="birthdate" value="{{ old('birthdate') }}">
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
                                                <option value="MARRIED" selected="">MARRIED</option>
                                                <option value="UNMARRIED">UNMARRIED</option>
                                                <option value="DIVORCED">DIVORCED</option>
                                                <option value="SEPARATED">SEPARATED</option>
                                                <option value="OTHER">OTHER</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Education</span>
                                            <input type="text" class="form-control" name="education" value="{{ old('education') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('education'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Occupation</span>
                                            <input type="text" class="form-control" name="occupation" value="{{ old('occupation') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('occupation'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    {{-- <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Occupation Address</span>
                                            <input type="text" class="form-control" name="occuaddress" value="{{ old('occuaddress') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('occuaddress'){{ $message }}@enderror
                                        </span>
                                    </div> --}}

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Address 1</span>
                                            <input type="text" required class="form-control" name="address1" value="{{ old('address1') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('address1'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Address 2</span>
                                            <input type="text" required class="form-control" name="address2" value="{{ old('address2') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('address2'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Address 3</span>
                                            <input type="text" class="form-control" name="address3" value="{{ old('address3') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('address3'){{ $message }}@enderror
                                        </span>
                                    </div>

                                    <div class="col-sm-6 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Email Id.</span>
                                            <input type="email" class="form-control" name="emailid" value="{{ old('emailid') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('emailid'){{ $message }}@enderror
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                    {{-- <div class="col-md-4 mb-2">
                                        <div class="input-group mb-2">
                                            <label class="input-group-text" for="inputGroupSelect01">Country</label>
                                            <select class="choices form-select" name="country">
                                                @foreach ($payMode as $paydata)
                                                    <option value="{{ $paydata->id }}">{{ $paydata->paymode }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-2">
                                        <div class="input-group mb-2">
                                            <label class="input-group-text" for="inputGroupSelect01">State</label>
                                            <select class="choices form-select" name="state">
                                                @foreach ($payMode as $paydata)
                                                    <option value="{{ $paydata->id }}">{{ $paydata->paymode }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-2">
                                        <div class="input-group mb-2">
                                            <label class="input-group-text" for="inputGroupSelect01">City</label>
                                            <select class="choices form-select" name="city">
                                                @foreach ($payMode as $paydata)
                                                    <option value="{{ $paydata->id }}">{{ $paydata->paymode }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div> --}}
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Country</span>
                                            <input type="text" required class="form-control" name="country" value="INDIA" value="{{ old('country') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('country'){{ $message }}@enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">State</span>
                                            <input type="text" required class="form-control" name="state" value="GUJARAT" value="{{ old('state') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('state'){{ $message }}@enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">City</span>
                                            <input type="text" required class="form-control" name="city" value="{{ old('city') }}">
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
                                            <input type="text" required class="form-control" name="pincode" value="{{ old('pincode') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('pincode'){{ $message }}@enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Contact No.</span>
                                            <input type="text" class="form-control" name="contactno" value="{{ old('contactno') }}">
                                        </div>
                                        <span class="text-danger">
                                            @error('contactno'){{ $message }}@enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-4 mb-2">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Mobile No.</span>
                                            <input type="text" required class="form-control" name="mobileno" value="{{ old('mobileno') }}">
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
                                        value="ADD DETAILS">
                                    <input type="reset" name="ResetImage" class="btn btn-primary rounded-pill"
                                        value="RESET">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

@if(count($FamilyData)>0)
    <section class="section">
        <div class="card">{{--
            <div class="card-header">
                Family Members Details
            </div> --}}
            <div class="card-body" style="overflow-x: auto;">
                <table class="table" id="table1">
                    <thead>
                        <tr>
                            <th style="text-align:center">NO</th>
                            <th style="display:none;">FMID</th>
                            <th>NAME</th>
                            <th>BIRTH DATE</th>
                            <th>STATE</th>
                            <th>CITY</th>
                            <th>MOBILE NO.</th>
                            <th style="text-align:center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @csrf
                        @php
                            $i = 0;
                            //dd($getData);
                        @endphp
                        @foreach ($FamilyData as $data)
                            <tr>
                                <td align="center">{{ ++$i }}</td>
                                <td style="display:none;">{{ $data->FAMILY_ID }}</td>
                                <td>{{ $data->FIRST_NAME }} {{ $data->MIDDLE_NAME }} {{ $data->LAST_NAME }}</td>
                                <td>{{ date('d-m-Y',strtotime($data->BIRTH_DATE)) }}</td>
                                <td>{{ $data->STATE }}</td>
                                <td>{{ $data->CITY }}</td>
                                <td>{{ $data->MOBILE_NO }}</td>
                                <td align="center">
                                    <a href="{{ route('User.EditFamilyDetails',$data->FAMILY_ID) }}" class="badge bg-primary">Edit</a>

                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('User.DeleteFamilyDetails',$data->FAMILY_ID) }}" class="badge bg-danger">Delete</a>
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
</div>
@endsection
