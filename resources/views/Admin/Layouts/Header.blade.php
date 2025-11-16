<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ગલાલસંગ જેતસંગ પટેલ પરિવાર</title>

    <link rel="stylesheet" href="{{ url('Admin/assets/css/main/app.css')}}">
    <link rel="stylesheet" href="{{ url('Admin/assets/css/main/app-dark.css')}}">
    <link rel="shortcut icon" href="{{ url('Admin/assets/images/logo/favicon.svg')}}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ url('Admin/assets/images/logo/favicon.png')}}" type="image/png">

<link rel="stylesheet" href="{{ url('Admin/assets/css/shared/iconly.css')}}">

<link rel="stylesheet" href="{{ url('Admin/assets/css/pages/fontawesome.css')}}">
<link rel="stylesheet" href="{{ url('Admin/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css')}}">
<link rel="stylesheet" href="{{ url('Admin/assets/css/pages/datatables.css')}}">

</head>

<body class="theme-light">
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
    <div class="sidebar-header position-relative">
        <div class="d-flex justify-content-between align-items-center">
            <div class="logo">
                <a href="{{ route('Admin.Dashboard') }}">
                    {{-- <img src="{{ url('Admin/assets/images/logo/logo1.png')}}" alt="Logo" srcset="" style="height: 200px;width:200px;"> --}}
                    <p style="text-align:center;">ગલાલસંગ જેતસંગ પટેલ પરિવાર</p>
                </a>
            </div>
            <div class="theme-toggle d-flex gap-2  align-items-center mt-2">
                <div class="form-check form-switch fs-6">
                    <input class="form-check-input  me-0" type="checkbox" id="toggle-dark" style="visibility: hidden;">
                    <label class="form-check-label" ></label>
                </div>
            </div>
            <div class="sidebar-toggler  x">
                <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
            </div>
        </div>
    </div>
    <div class="sidebar-menu">
        <ul class="menu">

            <li class="sidebar-item {{ request()->is('Admin/Dashboard')?'active':''}} ">
                <a href="{{ route('Admin.Dashboard') }}" class='sidebar-link'>
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->is('Admin/FamilyMembers*')?'active':''}}">
                <a href="{{ route('Admin.FamilyMembers') }}" class='sidebar-link'>
                    <i class="bi bi-stack"></i>
                    <span>Family Members</span>
                </a>
            </li>

            {{-- <li class="sidebar-item {{ request()->is('Admin/*News*')?'active':''}}">
                <a href="{{ route('Admin.News') }}" class='sidebar-link'>
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>News/Announcements</span>
                </a>
            </li> --}}

            {{-- <li class="sidebar-item  has-sub {{ request()->is('Admin/Master/*')?'active':''}}">
                <a href="#" class='sidebar-link'>
                    <i class="bi bi-stack"></i>
                    <span>Masters</span>
                </a>
                <ul class="submenu {{ request()->is('Admin/Master/*')?'active':''}}">
                    <li class="submenu-item {{ request()->is('Admin/Master/UserRoles')?'active' :''}}">
                        <a href="{{ route('Admin.User.UserRoles') }}">User Roles</a>
                    </li>
                    <li class="submenu-item ">
                        <a href="component-alert.html">Users</a>
                    </li>
                    <li class="submenu-item ">
                        <a href="{{ route('Admin.Country') }}">Country</a>
                    </li>
                    <li class="submenu-item ">
                        <a href="{{ route('Admin.State') }}">State</a>
                    </li>
                    <li class="submenu-item ">
                        <a href="{{ route('Admin.City') }}">City</a>
                    </li>
                </ul>
            </li> --}}

            <li class="sidebar-item  has-sub {{ request()->is('Admin/Reports/*')?'active':''}}">
                <a href="#" class='sidebar-link'>
                    <i class="bi bi-stack"></i>
                    <span>Reports</span>
                </a>
                <ul class="submenu {{ request()->is('Admin/Reports/*')?'active':''}}">
                    <li class="submenu-item {{ request()->is('Admin/Reports/')?'active' :''}}">
                        <a href="{{ route('Admin.Reports.FamilyMembers') }}">Family Members</a>
                    </li>
                </ul>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('Admin.Logout') }}" class='sidebar-link'>
                    <i class="bi bi-logout-fill"></i>
                    <span style="color:red;">Logout</span>
                </a>
            </li>
        </ul>
    </div>
</div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
