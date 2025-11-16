<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>E.V.K.K.G - Login</title>
        <link rel="stylesheet" href="{{ url('Admin/assets/css/main/app.css')}}">
        <link rel="stylesheet" href="{{ url('Admin/assets/css/pages/auth.css')}}">
        <link rel="shortcut icon" href="{{ url('Admin/assets/images/logo/favicon.svg')}}" type="image/x-icon">
        <link rel="shortcut icon" href="{{ url('Admin/assets/images/logo/favicon.png')}}" type="image/png">
    </head>

    <body>
        <div id="auth">

    <div class="row h-100">
        <div class="col-lg-12 col-12">
            @if(Session::get('Success'))
                <div class="alert alert-success">
                    {{Session::get('Success')}}
                </div>
            @endif
            @if(Session::get('Fail'))
                <div class="alert alert-danger">
                    {{Session::get('Fail')}}
                </div>
            @endif
            <div id="auth-left">
                <div class="auth-logo text-center" style="margin-bottom: 1rem;">
                    <a href="{{ route('Login') }}"><img src="{{ url('Admin/assets/images/logo/logo.png')}}" alt="Logo" srcset="" style="height: 160px;width:160px;"></a>
                </div>
                <h2 class="auth-title text-center" style="font-size: 39px;">SIGN IN</h2>
                {{-- <p class="auth-subtitle mb-5">Log in with your data that you entered during registration.</p> --}}

                <form action="{{ route('VerifyLogin') }}" method="POST">
                    @csrf
                    <div class="form-group position-relative has-icon-left mb-4">
                        <input type="text" autofocus class="form-control form-control-xl" id="username" name="username" placeholder="Mobile" value="{{ old('username') }}">
                        <div class="form-control-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        <span class="text-danger">@error('username'){{ $message }} @enderror</span>
                    </div>
                    <div class="form-group position-relative has-icon-left mb-4">
                        <input type="password" class="form-control form-control-xl" id="userpass" name="userpass" placeholder="Password">
                        <div class="form-control-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <span class="text-danger">@error('userpass'){{ $message }} @enderror</span>
                    </div>
                    <button class="btn btn-primary btn-block btn-lg shadow-lg">Log in</button>
                </form>
                <div class="text-center mt-3 text-lg fs-4">
                    <p class="text-gray-600">Don't have an account?<br/><a href="{{ route('Register') }}" class="font-bold">Sign
                            up</a>.</p>
                    {{-- <p><a class="font-bold" href="auth-forgot-password.html">Forgot password?</a>.</p> --}}
                </div>
            </div>
        </div>
    </div>

        </div>
    </body>

</html>
