@extends('Admin.Layouts.Main')

@section('main')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Family Members Details</h3>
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

@if(count($FamilyMembers)>0)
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
                            <th style="display:none;">PERSONID</th>
                            <th style="display:none;">RELATIONSHIP</th>
                            <th>NAME</th>
                            <th style="display:none;">FAMILY NAME</th>
                            <th>BIRTH DATE</th>
                            <th style="display:none;">GENDER</th>
                            <th style="display:none;">MARITAL STATUS</th>
                            <th style="display:none;">EDUCATION</th>
                            <th style="display:none;">OCCUPATION</th>
                            <th style="display:none;">OCCUPATION ADDRESS</th>
                            <th style="display:none;">ADDRESS1</th>
                            <th style="display:none;">ADDRESS2</th>
                            <th style="display:none;">ADDRESS3</th>
                            <th style="display:none;">COUNTRY</th>
                            <th>STATE</th>
                            <th>CITY</th>
                            <th style="display:none;">PINCODE</th>
                            <th style="display:none;">CONTACT NO</th>
                            <th>MOBILE NO.</th>
                            <th style="display:none;">EMAIL ID</th>
                            <th style="text-align:center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @csrf
                        @php
                            $i = 0;
                            //dd($getData);
                        @endphp
                        @foreach ($FamilyMembers as $data)
                            <tr>
                                <td align="center">{{ ++$i }}</td>
                                <td style="display:none;">{{ $data->FAMILY_ID }}</td>
                                <td style="display:none;">{{ $data->PERSON_ID }}</td>
                                <td style="display:none;">{{ $data->RELATIONSHIP }}</td>
                                <td>{{ $data->FIRST_NAME }} {{ $data->MIDDLE_NAME }} {{ $data->LAST_NAME }}</td>
                                <td style="display:none;">{{ $data->FAMILY_NAME }}</td>
                                <td>{{ date('d-m-Y',strtotime($data->BIRTH_DATE)) }}</td>
                                <td style="display:none;">{{ $data->GENDER }}</td>
                                <td style="display:none;">{{ $data->MARITAL_STATUS }}</td>
                                <td style="display:none;">{{ $data->EDUCATION }}</td>
                                <td style="display:none;">{{ $data->OCCUPATION }}</td>
                                {{-- <td style="display:none;">{{ $data->OCCU_ADDRESS }}</td> --}}
                                <td style="display:none;">{{ $data->ADDRESS1 }}</td>
                                <td style="display:none;">{{ $data->ADDRESS2 }}</td>
                                <td style="display:none;">{{ $data->ADDRESS3 }}</td>
                                <td style="display:none;">{{ $data->COUNTRY }}</td>
                                <td>{{ $data->STATE }}</td>
                                <td>{{ $data->CITY }}</td>
                                <td style="display:none;">{{ $data->PINCODE }}</td>
                                <td style="display:none;">{{ $data->CONTACT_NO }}</td>
                                <td>{{ $data->MOBILE_NO }}</td>
                                <td style="display:none;">{{ $data->EMAIL_ID }}</td>
                                <td align="center">
                                    {{-- <button type="button" class="badge bg-success" data-bs-toggle="modal" data-bs-target="#inlineForm">
                                    View </button> --}}
                                    {{-- <button type="button" class="badge bg-success" data-bs-toggle="modal" data-bs-target="#exampleModalScrollable">
                                        View
                                    </button> --}}

                                    {{-- <a href="{{ route('Admin.ViewFamilyData',$data->USER_ID) }}" id="viewModal" class="badge bg-success" data-bs-toggle="modal" data-bs-target="#viewModal{{ $data->FAMILY_ID }}">View</a> --}}
                                        <!--scrolling content Modal -->
                                    <div class="modal fade" id="viewModal{{ $data->FAMILY_ID }}" tabindex="-1" role="dialog"
                                        aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                                        <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalScrollableTitle">Family Members Details</h5>
                                                    <button type="button" class="close" data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                        <i data-feather="x"></i>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    @if(count($FData)>0)
                                                        <section class="section">
                                                            <div class="card">
                                                                <div class="card-body" style="overflow-x: auto;">
                                                                    <table class="table" id="table1">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="text-align:center">NO</th>
                                                                                <th style="display:none;">FMID</th>
                                                                                <th style="display:none;">PERSONID</th>
                                                                                <th style="display:none;">RELATIONSHIP</th>
                                                                                <th>NAME</th>
                                                                                <th style="display:none;">FAMILY NAME</th>
                                                                                <th>BIRTH DATE</th>
                                                                                <th style="display:none;">GENDER</th>
                                                                                <th style="display:none;">MARITAL STATUS</th>
                                                                                <th style="display:none;">EDUCATION</th>
                                                                                <th style="display:none;">OCCUPATION</th>
                                                                                <th style="display:none;">OCCUPATION ADDRESS</th>
                                                                                <th style="display:none;">ADDRESS1</th>
                                                                                <th style="display:none;">ADDRESS2</th>
                                                                                <th style="display:none;">ADDRESS3</th>
                                                                                <th style="display:none;">COUNTRY</th>
                                                                                <th>STATE</th>
                                                                                <th>CITY</th>
                                                                                <th style="display:none;">PINCODE</th>
                                                                                <th style="display:none;">CONTACT NO</th>
                                                                                <th>MOBILE NO.</th>
                                                                                <th style="display:none;">EMAIL ID</th>
                                                                                <th style="text-align:center">ACTION</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @csrf
                                                                            @php
                                                                                $i = 0;
                                                                                //dd($getData);
                                                                            @endphp
                                                                            @foreach ($FData as $data)
                                                                                <tr>
                                                                                    <td align="center">{{ ++$i }}</td>
                                                                                    <td style="display:none;">{{ $data->FAMILY_ID }}</td>
                                                                                    <td style="display:none;">{{ $data->PERSON_ID }}</td>
                                                                                    <td style="display:none;">{{ $data->RELATIONSHIP }}</td>
                                                                                    <td>{{ $data->FIRST_NAME }} {{ $data->MIDDLE_NAME }} {{ $data->LAST_NAME }}</td>
                                                                                    <td style="display:none;">{{ $data->FAMILY_NAME }}</td>
                                                                                    <td>{{ date('d-m-Y',strtotime($data->BIRTH_DATE)) }}</td>
                                                                                    <td style="display:none;">{{ $data->GENDER }}</td>
                                                                                    <td style="display:none;">{{ $data->MARITAL_STATUS }}</td>
                                                                                    <td style="display:none;">{{ $data->EDUCATION }}</td>
                                                                                    <td style="display:none;">{{ $data->OCCUPATION }}</td>
                                                                                    {{-- <td style="display:none;">{{ $data->OCCU_ADDRESS }}</td> --}}
                                                                                    <td style="display:none;">{{ $data->ADDRESS1 }}</td>
                                                                                    <td style="display:none;">{{ $data->ADDRESS2 }}</td>
                                                                                    <td style="display:none;">{{ $data->ADDRESS3 }}</td>
                                                                                    <td style="display:none;">{{ $data->COUNTRY }}</td>
                                                                                    <td>{{ $data->STATE }}</td>
                                                                                    <td>{{ $data->CITY }}</td>
                                                                                    <td style="display:none;">{{ $data->PINCODE }}</td>
                                                                                    <td style="display:none;">{{ $data->CONTACT_NO }}</td>
                                                                                    <td>{{ $data->MOBILE_NO }}</td>
                                                                                    <td style="display:none;">{{ $data->EMAIL_ID }}</td>
                                                                                    <td align="center">
                                                                                        <button type="button" class="badge bg-success" data-bs-toggle="modal" data-bs-target="#inlineForm">
                                                                                        View </button>
                                                                                        <a href="{{ route('Admin.EditFamilyMembers',$data->FAMILY_ID) }}" class="badge bg-primary">Edit</a>

                                                                                        @csrf
                                                                                        @method('DELETE')
                                                                                        <a href="{{ route('Admin.DeleteFamilyMembers',$data->FAMILY_ID) }}" class="badge bg-danger">Delete</a>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </section>
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light-secondary"
                                                        data-bs-dismiss="modal">
                                                        <i class="bx bx-x d-block d-sm-none"></i>
                                                        <span class="d-none d-sm-block">Close</span>
                                                    </button>
                                                    <button type="button" class="btn btn-primary ml-1" data-bs-dismiss="modal">
                                                        <i class="bx bx-check d-block d-sm-none"></i>
                                                        <span class="d-none d-sm-block">Accept</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <a href="{{ route('User.EditFamilyDetails',$data->FAMILY_ID) }}" class="badge bg-success">View</a> --}}
                                    <a href="{{ route('Admin.EditFamilyMembers',$data->FAMILY_ID) }}" class="badge bg-primary">Edit</a>

                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('Admin.DeleteFamilyMembers',$data->FAMILY_ID) }}" class="badge bg-danger">Delete</a>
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



<!--login form Modal -->
{{-- <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog"
aria-labelledby="myModalLabel33" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel33">Family Members Details</h4>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <form action="#">
                <div class="modal-body">
                    @if(count($FamilyMembers)>0)
                        <section class="section">
                            <div class="card">
                                <div class="card-body" style="overflow-x: auto;">
                                    <table class="table" id="table1">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center">NO</th>
                                                <th style="display:none;">FMID</th>
                                                <th style="display:none;">PERSONID</th>
                                                <th style="display:none;">RELATIONSHIP</th>
                                                <th>NAME</th>
                                                <th style="display:none;">FAMILY NAME</th>
                                                <th>BIRTH DATE</th>
                                                <th style="display:none;">GENDER</th>
                                                <th style="display:none;">MARITAL STATUS</th>
                                                <th style="display:none;">EDUCATION</th>
                                                <th style="display:none;">OCCUPATION</th>
                                                <th style="display:none;">OCCUPATION ADDRESS</th>
                                                <th style="display:none;">ADDRESS1</th>
                                                <th style="display:none;">ADDRESS2</th>
                                                <th style="display:none;">ADDRESS3</th>
                                                <th style="display:none;">COUNTRY</th>
                                                <th>STATE</th>
                                                <th>CITY</th>
                                                <th style="display:none;">PINCODE</th>
                                                <th style="display:none;">CONTACT NO</th>
                                                <th>MOBILE NO.</th>
                                                <th style="display:none;">EMAIL ID</th>
                                                <th style="text-align:center">ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @csrf
                                            @php
                                                $i = 0;
                                                //dd($getData);
                                            @endphp
                                            @foreach ($FamilyMembers as $data)
                                                <tr>
                                                    <td align="center">{{ ++$i }}</td>
                                                    <td style="display:none;">{{ $data->FAMILY_ID }}</td>
                                                    <td style="display:none;">{{ $data->PERSON_ID }}</td>
                                                    <td style="display:none;">{{ $data->RELATIONSHIP }}</td>
                                                    <td>{{ $data->FIRST_NAME }} {{ $data->MIDDLE_NAME }} {{ $data->LAST_NAME }}</td>
                                                    <td style="display:none;">{{ $data->FAMILY_NAME }}</td>
                                                    <td>{{ date('d-m-Y',strtotime($data->BIRTH_DATE)) }}</td>
                                                    <td style="display:none;">{{ $data->GENDER }}</td>
                                                    <td style="display:none;">{{ $data->MARITAL_STATUS }}</td>
                                                    <td style="display:none;">{{ $data->EDUCATION }}</td>
                                                    <td style="display:none;">{{ $data->OCCUPATION }}</td>
                                                    <td style="display:none;">{{ $data->OCCU_ADDRESS }}</td>
                                                    <td style="display:none;">{{ $data->ADDRESS1 }}</td>
                                                    <td style="display:none;">{{ $data->ADDRESS2 }}</td>
                                                    <td style="display:none;">{{ $data->ADDRESS3 }}</td>
                                                    <td style="display:none;">{{ $data->COUNTRY }}</td>
                                                    <td>{{ $data->STATE }}</td>
                                                    <td>{{ $data->CITY }}</td>
                                                    <td style="display:none;">{{ $data->PINCODE }}</td>
                                                    <td style="display:none;">{{ $data->CONTACT_NO }}</td>
                                                    <td>{{ $data->MOBILE_NO }}</td>
                                                    <td style="display:none;">{{ $data->EMAIL_ID }}</td>
                                                    <td align="center">
                                                        <button type="button" class="badge bg-success" data-bs-toggle="modal" data-bs-target="#inlineForm">
                                                        View </button>
                                                        <a href="{{ route('Admin.EditFamilyMembers',$data->FAMILY_ID) }}" class="badge bg-primary">Edit</a>

                                                        @csrf
                                                        @method('DELETE')
                                                        <a href="{{ route('Admin.DeleteFamilyMembers',$data->FAMILY_ID) }}" class="badge bg-danger">Delete</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary"
                        data-bs-dismiss="modal">
                        <i class="bx bx-x d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Close</span>
                    </button>
                    <button type="button" class="btn btn-primary ml-1"
                        data-bs-dismiss="modal">
                        <i class="bx bx-check d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">login</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div> --}}


