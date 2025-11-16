<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>E.V.K.K.G - Login</title>
        <link rel="stylesheet" href="{{ url('Admin/assets/css/main/app.css') }}">
        <link rel="stylesheet" href="{{ url('Admin/assets/css/pages/auth.css') }}">
        <link rel="shortcut icon" href="{{ url('Admin/assets/images/logo/favicon.svg') }}" type="image/x-icon">
        <link rel="shortcut icon" href="{{ url('Admin/assets/images/logo/favicon.png') }}" type="image/png">
    </head>
    <body>
        <div id="auth">

    <div class="row h-100">
        <div class="col-lg-12 col-12">
            <div id="auth-left">
                <div class="auth-logo text-center" style="margin-bottom: 1rem;">
                    <a href="{{ route('Admin.Dashboard') }}"><img src="{{ url('Admin/assets/images/logo/logo.png')}}" alt="Logo" srcset="" style="height: 160px;width:160px;"></a>
                </div>
                <h2 class="auth-title text-center" style="font-size: 39px;">SIGN UP</h2>
                <form action="{{ route('RegisterUser') }}" method="POST">
                    @if(Session::get('Success'))
                        <div class="alert alert-sucess">
                            {{Session::get('Success')}}
                        </div>
                    @endif
                    @if(Session::get('Fail'))
                        <div class="alert alert-danger">
                            {{Session::get('Fail')}}
                        </div>
                    @endif
                    @csrf
                    <div class="form-group position-relative has-icon-left mb-4">
                        {{-- <label for="userrole">Select User Role</label> --}}
                        <select name="userrole" class="form-control form-control-xl">
                            @foreach ($UserRoles as $ur)
                                <option value="{{ $ur->userrole_id }}" selected>{{ $ur->userrole_desc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group position-relative has-icon-left mb-4">
                        <input type="text" class="form-control form-control-xl" id="mobile" name="mobile" placeholder="Mobile" value="{{ old('mobile') }}">
                        <div class="form-control-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        <span class="text-danger">@error('mobile'){{ $message }} @enderror</span>
                    </div>
                    <div class="form-group position-relative has-icon-left mb-4">
                        <input type="text" class="form-control form-control-xl" id='email' name='email' placeholder="Email" value="{{ old('email') }}">
                        <div class="form-control-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <span class="text-danger">@error('email'){{ $message }} @enderror</span>
                    </div>
                    <div class="form-group position-relative has-icon-left mb-4">
                        <input type="password" class="form-control form-control-xl" id="userpass" name="userpass" placeholder="Password" >
                        <div class="form-control-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <span class="text-danger">@error('userpass'){{ $message }} @enderror</span>
                    </div>
                    <div class="form-group position-relative has-icon-left mb-4">
                        <input type="password" class="form-control form-control-xl" id="confpass" name="confpass" placeholder="Confirm Password">
                        <div class="form-control-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <span class="text-danger">@error('confpass'){{ $message }} @enderror</span>
                    </div>
                    <button class="btn btn-primary btn-block btn-lg shadow-lg mt-2">Register</button>
                </form>
                <div class="text-center mt-5 text-lg fs-4">
                    <p class='text-gray-600'>Already have an account? <br/><a href="{{ route('Login') }}" class="font-bold">Log
                            in</a>.</p>
                </div>
            </div>
        </div>
        {{-- <div class="col-lg-7 d-none d-lg-block">
            <div id="auth-right">

            </div>
        </div> --}}
    </div>

        </div>
    </body>

</html>
