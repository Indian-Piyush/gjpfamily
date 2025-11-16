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

@if(count($FamilyMembers)>0)
    <section class="section">
        <div class="card">{{--
            <div class="card-header">
                Family Members Details
            </div> --}}
            <div class="card-body" style="overflow-x: auto;">
                <table class="table" id="tblFamilyMembers">
                    <thead>
                        <tr>
                            <th style="text-align:center">NO</th>
                            <th style="display:none;">FMID</th>
                            <th style="display:none;">PERSONID</th>
                            <th>NAME</th>
                            <th>RELATIONSHIP</th>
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
                        </tr>
                    </thead>
                    <tbody>
                        @csrf

                        @foreach ($FamilyMembers as $data)
                            @if ($data->RELATIONSHIP == 'FAMILY HEAD')
                                {{-- <tr><td colspan='22' style="display:none;">&nbsp;</td></tr> --}}
                                @php $i = 0; @endphp
                                <tr style="font-weight: bold;">
                                    <td align="center">{{ ++$i }}</td>
                                    <td style="display:none;">{{ $data->FAMILY_ID }}</td>
                                    <td style="display:none;">{{ $data->PERSON_ID }}</td>
                                    <td>{{ $data->FIRST_NAME }} {{ $data->MIDDLE_NAME }} {{ $data->LAST_NAME }}</td>
                                    <td>{{ $data->RELATIONSHIP }}</td>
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
                                </tr>
                            @else
                                <tr>
                                    <td align="center">{{ ++$i }}</td>
                                    <td style="display:none;">{{ $data->FAMILY_ID }}</td>
                                    <td style="display:none;">{{ $data->PERSON_ID }}</td>
                                    <td>{{ $data->FIRST_NAME }} {{ $data->MIDDLE_NAME }} {{ $data->LAST_NAME }}</td>
                                    <td>{{ $data->RELATIONSHIP }}</td>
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
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endif
</div>
@endsection

