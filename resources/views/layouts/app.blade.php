<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Vườn Cây</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.15/css/bootstrap-multiselect.css"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.15/js/bootstrap-multiselect.min.js">
    </script>
    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    



    <link rel="stylesheet" href="/mazer-1.0.0/dist/assets/css/bootstrap.css">

    <link rel="stylesheet" href="/mazer-1.0.0/dist/assets/vendors/iconly/bold.css">

    <link rel="stylesheet" href="/mazer-1.0.0/dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="/mazer-1.0.0/dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="/mazer-1.0.0/dist/assets/css/app.css">
    <link rel="stylesheet" href="/mazer-1.0.0/dist/assets/css/all_l.css">
    <link rel="stylesheet" href="/mazer-1.0.0/dist/assets/css/button_fn.css">
    <link rel="stylesheet" href="/FontAwesome6.4Pro/css/all.css">
    <link rel="shortcut icon" href="/imgs/logo_vc.jpg" type="image/x-icon">
    <link rel="stylesheet" href="/sneat-1.0.0/assets/vendor/fonts/boxicons.css" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.tailwindcss.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    {{-- Chartjs --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

    <!-- Tempus Dominus Datepicker -->
    <!-- Popperjs -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@eonasdan/tempus-dominus@6.9.4/dist/js/tempus-dominus.min.js"
        crossorigin="anonymous"></script>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@eonasdan/tempus-dominus@6.9.4/dist/css/tempus-dominus.min.css"
        crossorigin="anonymous">

</head>

<body>
    <div class="loading-wrapper">
        <span class="loader"></span>
    </div>
    <style>
        body {
            line-height:1.4;
            background-color: #f2f3f4 !important;
        }
        .dt-type-numeric {
            text-align: left !important
        }
        .dropdown-toggle:after {
            display: none;
        }
        .loading-wrapper {
            position: fixed;
            background-color: rgb(248, 248, 248);
            z-index: 1000;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center
        }

        .loader {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: inline-block;
            border-top: 4px solid #FFF;
            border-right: 4px solid transparent;
            box-sizing: border-box;
            animation: rotation 1s linear infinite;
        }

        .loader::after {
            content: '';
            box-sizing: border-box;
            position: fixed;
            left: 0;
            top: 0;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border-bottom: 4px solid #31b131;
            border-left: 4px solid transparent;
        }
        /* Custom Page Header Styling */
.custom-page-header {
    background-color: #fff;
    border: 1px solid #c8e6c9;
    /* Light green border */
    border-radius: 10px;
    padding: 10px 15px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.page-title-bar {
    border-left: 5px solid #00904a;
    /* Deep green vertical bar */
    padding-left: 10px;
}
        @keyframes rotation {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* TOP HEADER STYLES */
        .top-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background-color: #00904a;
            z-index: 1200;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            color: #fff;
        }

        .header-left, .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .top-header .header-center {
            font-size: 1.1rem;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            flex-grow: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-logo img {
            height: 40px;
            border-radius: 50%;
            background: #fff;
            padding: 2px;
        }

        .brand-text {
           font-weight: 600;
            font-size: 1.2rem;
            letter-spacing: 1px;
        }

        .nav-icon {
            color: #fff;
            font-size: 1.2rem;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            transition: background 0.3s;
        }

        .nav-icon:hover {
            background-color: rgba(255,255,255,0.2);
            color: #fff;
        }

        .badge-notification {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: #ff3e1d;
            color: #fff;
            font-size: 0.7rem;
            padding: 2px 5px;
            border-radius: 50%;
            line-height: 1;
        }

        .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 20px;
            transition: background 0.3s;
        }

        .user-profile:hover {
            background-color: rgba(255,255,255,0.1);
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        /* #sidebar {
            top: 60px !important;
            height: calc(100vh - 60px) !important;
        } */
        .sidebar-menu{
            margin-top: 40px !important;
        }
        .sidebar-wrapper {
             height: 100% !important;
        }
        .sidebar-item.active > .sidebar-link {
            background-color: #fff !important;
            color: #00904a !important;
            font-weight: 700 !important;
            border-radius: 10px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        
        .sidebar-item.active > .sidebar-link i,
        .sidebar-item.active > .sidebar-link svg {
            color: #00904a !important;
            stroke: #00904a !important; 
            fill: #00904a !important;
        }
        .sidebar-item.active > .sidebar-link svg[fill="none"] {
            fill: none !important;
        }

        .sidebar-item.active .submenu {
            margin-top: 5px;
        }

        .submenu-item:hover {
            background-color: #fff !important;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding-left: 10px !important;
        }
        .submenu-item:hover a,
        .submenu-item:hover i,
        .submenu-item:hover svg,
        .submenu-item:hover li {
            color: #00904a !important;
            stroke: #00904a !important;
            fill: #00904a !important;
        }
        .submenu-item.active {
            background-color: #fff !important;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding-left: 10px !important;
        }

        .submenu-item.active > a {
            color: #00904a !important;
            font-weight: 700 !important;
        }

        .submenu-item.active i, 
        .submenu-item.active svg {
            color: #00904a !important;
            stroke: #00904a !important;
        }
        .submenu-item {
            text-align: left !important;
            justify-content: flex-start !important;
            padding-left: 0px !important;
        }
        
        ul.submenu {
            padding-left: 0 !important;
            margin-left: 0 !important;
        }

        .submenu-item a {
            justify-content: flex-start !important;
            text-align: left !important;
            width: 100%;
            display: flex;
            align-items: center;
            padding-left: 10px;
        }

        /* Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            z-index: 1000; 
            backdrop-filter: blur(0.1px);
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Ensure sidebar wrapper is above the overlay */
        .sidebar-wrapper {
            z-index: 1100 !important;
        }
    </style>
    <div id="app">
        <nav class="top-header">
            <!-- Left: Toggle, Logo, Brand -->
            <div class="header-left">
                <a href="javascript:void(0);" class="nav-icon layout-menu-toggle" id="header-toggle-btn">
                    <i class="bx bx-menu-alt-left" style="font-size: 1.8rem; color: white;"></i>
                </a>
                <div class="brand-logo">
                    <a href="/" class="nav-icon">
                        <img src="/assets/images/1590726485_logo-VRG-bn.jpg" alt="Logo">
                    </a>
                </div>
                <div class="brand-text">Điện Biên</div>
            </div>

            <!-- Center: Title -->
            <div class="header-center d-none d-md-block">
                Hệ Thống Quản Lý Vườn Cây
            </div>

            <!-- Right: Icons, User -->
            <div class="header-right">
                <!-- User Dropdown -->
                <div class="dropdown">
                    <div class="user-profile dropdown-toggle hide-arrow" data-bs-toggle="dropdown" type="button"
                        id="userDropdownButton">
                        <img src="/assets/images/User-avatar.svg.png" class="user-avatar" alt="Avatar">
                        <div class="d-none d-lg-block text-start ms-2" style="line-height: 1.2;">
                            <span class="d-block fw-bold" style="font-size:0.9rem;">{{Auth::user()->name}}</span>
                            <small style="font-size: 0.75rem; opacity: 0.8;">{{implode(', ', Auth::user()->roless->pluck('name')->toArray())}}</small>
                        </div>
                        <i class="bx bx-chevron-down ms-1 d-none d-lg-block"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end" id="userDropdownMenu">
                        <li>
                            <a class="dropdown-item" href="#">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online">
                                            <img src="/assets/images/User-avatar.svg.png" alt class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="fw-semibold d-block">{{Auth::user()->name}}</span>
                                        <small class="text-muted">{{implode(', ', Auth::user()->roless->pluck('name')->toArray())}}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li><div class="dropdown-divider"></div></li>
                        <li>
                            <a class="dropdown-item" href="c-pass">
                                <i class="bx bx-key me-2"></i>
                                <span class="align-middle">Đổi mật khẩu</span>
                            </a>
                        </li>
                        <li>
                            <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                            <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                                <i class="bx bx-power-off me-2"></i>
                                <span class="align-middle">Thoát</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="sidebar-overlay"></div>

        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active" style="background-color: #34A853 !important;color: #697a8d; ">
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-item one-sub {{request()->is('home-Gd*') ? 'active' : ''}}">
                            <a href="{{ route('admin.dashboardVc') }}" class='sidebar-link'
                                onclick="toggleActive(this)">
                                <!-- <i class="fa-solid fa-house"></i> -->
                                <svg fill="#000000" xmlns="http://www.w3.org/2000/svg" 
                                    width="24px" height="24px" viewBox="0 0 52 52" enable-background="new 0 0 52 52" xml:space="preserve">
                                    <g>
                                        <path class="st0" d="M49,27h-5v22c0,0.6-0.4,1-1,1H33c-0.6,0-1-0.4-1-1V32H20v17c0,0.6-0.4,1-1,1H9c-0.6,0-1-0.4-1-1V27H3
                                            c-0.4,0-0.8-0.2-0.9-0.6C1.9,26,2,25.6,2.3,25.3l23-23c0.4-0.4,1.1-0.4,1.4,0l23,23c0.3,0.3,0.3,0.7,0.2,1.1S49.4,27,49,27z"/>
                                    </g>
                                </svg>
                                <span>Trang Chủ</span>
                            </a>
                        </li>
                        {{-- Quản Lý Vườn Cây --}}
                        {{-- @hasanyrole('Admin|Quản Lý') --}}
                        <li class="sidebar-item one-sub {{request()->is('factory/material-entry*') ? 'active' : ''}}">
                            <a href="{{ route('factory.material.entry') }}" class='sidebar-link'
                                onclick="toggleActive(this)">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
                                    width="24px" height="24px" viewBox="0 0 24 24" enable-background="new 0 0 24 24" xml:space="preserve">
                                    <g>
                                        <path class="st0" d="M26.516,21l3-3H30v0.93L27.93,21H26.516z M21,15.93l3-3V12h-0.484L21,14.516V15.93z M24,23.516l-3,3V27
                                            h0.93L24,24.93V23.516z M17.516,18L15,20.516V21h0.93l3-3H17.516z M21,22.516v1.414L26.93,18h-1.414L21,22.516z M18.516,21h1.414
                                            L24,16.93v-1.414L18.516,21z"/>
                                        <path class="st0" d="M30,17h-5v-5c0-0.552-0.448-1-1-1h-1V2c0-0.552-0.448-1-1-1H8C7.696,1,7.409,1.138,7.219,1.375l-4,5
                                            C3.077,6.553,3,6.773,3,7v23c0,0.552,0.448,1,1,1h18c0.552,0,1-0.448,1-1v-2h1c0.552,0,1-0.448,1-1v-5h5c0.552,0,1-0.448,1-1v-3
                                            C31,17.448,30.552,17,30,17z M8,2v5H4L8,2z M22,30H4V8h4c0.552,0,1-0.448,1-1V2h13v9h-1c-0.552,0-1,0.448-1,1v5h-5
                                            c-0.552,0-1,0.448-1,1v3c0,0.552,0.448,1,1,1h5v5c0,0.552,0.448,1,1,1h1V30z M30,21h-6v6h-3v-6h-6v-3h6v-6h3v6h6V21z"/>
                                    </g>
                                </svg>
                                <span>Nhập Nguyên Liệu</span>
                            </a>
                        </li>
                        <li class="sidebar-item has-sub {{ request()->is('plotsGD*') || request()->is('add-plots*') || request()->is('edit-plots*') || 
                                request()->is('seedgardens*') || request()->is('edit-seedgardens*') || 
                                request()->is('crops*') || request()->is('edit-crops*') || 
                                request()->is('ingredients*') || request()->is('farms*') || request()->is('vehicles*') || request()->is('plantingareas*') || 
                                request()->is('add-excel*') || request()->is('map-overview*') ? 'active' : '' }}">
                            <a href="#" class='sidebar-link {{ request()->is(' add-plots*') ||
                                request()->is('edit-plots*') ||
                                request()->is('seedgardens*') ||
                                request()->is('edit-seedgardens*') ||
                                request()->is('vehicles*') ||
                                request()->is('factorys*') ||
                                request()->is('import-ing*') ||
                                request()->is('add-ingredients*') ||
                                request()->is('save-ingredients*') ||
                                request()->is('edit-ingredients*') ||
                                request()->is('edit-plantingareas*') ||
                                request()->is('add-excel*') ||
                                request()->is('edit-excel*') ||
                                request()->is('map-overview*') ||
                                request()->is('add-plantingareas*') || request()->is('add-excel*')
                                ? 'active'
                                : '' }}'
                                onclick="toggleActive(this)">
                                {{-- <i class="fa-solid fa-house-tree"></i> --}}
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-trees w-5 h-5" aria-hidden="true">
                                    <path d="M10 10v.2A3 3 0 0 1 8.9 16H5a3 3 0 0 1-1-5.8V10a3 3 0 0 1 6 0Z"></path>
                                    <path d="M7 16v6"></path>
                                    <path d="M13 19v3"></path>
                                    <path
                                        d="M12 19h8.3a1 1 0 0 0 .7-1.7L18 14h.3a1 1 0 0 0 .7-1.7L16 9h.2a1 1 0 0 0 .8-1.7L13 3l-1.4 1.5">
                                    </path>
                                </svg>
                                <span>Vườn Cây</span>
                            </a>
                            <ul class="submenu {{ Route::is('plotsGD.index') || Route::is('add-plots') || Route::is('edit-plots') ||
                                    Route::is('add-ingredients') || Route::is('edit-ingredients') ||
                                    Route::is('farms.edit') ||
                                    Route::is('importIng.index') ||
                                    Route::is('farms.index') ||
                                    Route::is('crops.index') || 
                                    Route::is('seedgardens.index') || Route::is('edit-seedgardens') ||
                                    Route::is('add-excel') ||
                                    Route::is('edit-excel') ||
                                    Route::is('map-overview')
                                        ? 'active' : '' }}">
                                {{-- <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('farms.index') || Route::is('farms.add') || Route::is('farms.edit') ? 'active' : '' }}">
                                    <i class="fa-solid fa-tree text-white"></i>
                                    <a href="{{ route('farms.index') }}">Vườn Cây</a>
                                </li> --}}
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('map.overview') ? 'active' : '' }}">
                                    <i class="fa-solid fa-map-location-dot text-white"></i>
                                    <a href="{{ route('map.overview') }}">Bản Đồ</a>
                                </li>
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('plotsGD.index') || Route::is('plots.add') || Route::is('plots.edit') || Route::is('add-excel') ? 'active' : '' }}">
                                    <i class="fa-solid fa-chart-scatter text-white"></i>
                                    <a href="{{ route('plotsGD.index') }}">Lô</a>
                                </li>
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('seedgardens.index') || Route::is('seedgardens.edit') ? 'active' : '' }}">
                                    <i class="fa-solid fa-bag-seedling text-white"></i>
                                    <a href="{{ route('seedgardens.index') }}">Vườn Giống</a>
                                </li>
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('crops.index') || Route::is('crops.edit') ? 'active' : '' }}">
                                    <i class="fa-solid fa-trees text-white"></i>
                                    <a href="{{ route('crops.index') }}">Cây Trồng</a>
                                </li>

                            </ul>
                        </li>
                        {{-- @endhasanyrole --}}

                        {{-- <li class="sidebar-item one-sub {{ request()->is('workers*') ? 'active' : '' }}">
                            <a href="{{route('workers.index')}}" class='sidebar-link' onclick="toggleActive(this)">
                                <i class="fas fa-users"></i>
                                <span>Công Nhân</span>
                            </a>
                        </li> --}}
                        {{-- @hasanyrole('Admin|Quản Lý|Tổ Trưởng') --}}
                        <li
                            class="sidebar-item has-sub {{ request()->is('duty*') || request()->is('edit-duty*') || request()->is('teams*') || request()->is('edit-teams*') 
                                || request()->is('workers*') || request()->is('edit-workers*') || request()->is('add-workers*')  ? 'active' : '' }}">
                            <a href="#" class='sidebar-link {{ request()->is(' duty*') || request()->is('edit-duty*') ||
                                request()->is(' teams*') || request()->is('edit-teams*') ||
                                request()->is('workers*') || request()->is('edit-workers*') ||
                                request()->is('add-workers*')
                                ? 'active' : '' }}'
                                onclick="toggleActive(this)">
                                <!-- <i class="fas fa-users"></i> -->
                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 297 297" xmlns:xlink="http://www.w3.org/1999/xlink" enable-background="new 0 0 297 297">
                                    <g>
                                        <path class="st0" d="m148.85,58.072c15.466,0 28.047-12.582 28.047-28.047 0-15.465-12.582-28.047-28.047-28.047-15.465,0-28.047,12.582-28.047,28.047 0,15.466 12.582,28.047 28.047,28.047z"/>
                                        <path class="st0" d="m104.631,144.108h88.428c5.759,0 10.427-4.669 10.427-10.428v-38.556c0-10.673-6.859-20.137-17.001-23.46l-.047-.016-14.835-2.456c-1.263-0.388-2.612,0.28-3.066,1.526l-16.832,46.185c-0.971,2.664-4.739,2.664-5.71,0l-16.833-46.185c-0.367-1.006-1.316-1.636-2.333-1.636-0.241,0-15.567,2.564-15.567,2.564-10.226,3.407-17.058,12.887-17.058,23.606v38.429c1.42109e-14,5.759 4.668,10.427 10.427,10.427z"/>
                                        <path class="st0" d="m276.738,215.266c-0.055-0.018-0.11-0.036-0.165-0.053l-8.028-2.462c-2.415-0.74-5.037-0.155-6.907,1.535l-17.307,15.647-17.307-15.647c-1.87-1.691-4.493-2.277-6.907-1.535l-8.029,2.462c-0.055,0.017-0.11,0.035-0.165,0.053-12.12,4.04-20.262,15.338-20.262,28.113v44.477c0,3.958 3.208,7.166 7.166,7.166h91.006c3.958,0 7.166-3.208 7.166-7.166v-44.477c0.001-12.775-8.142-24.073-20.261-28.113z"/>
                                        <path class="st0" d="m244.331,207.808c16.496,0 29.917-13.421 29.917-29.917s-13.421-29.917-29.917-29.917c-16.497,0-29.918,13.421-29.918,29.917s13.421,29.917 29.918,29.917z"/>
                                        <path class="st0" d="m85.076,215.266c-0.055-0.018-0.11-0.036-0.165-0.053l-8.028-2.462c-2.414-0.742-5.037-0.156-6.907,1.535l-17.308,15.647-17.307-15.647c-1.87-1.691-4.493-2.277-6.907-1.535 0,0-8.137,2.497-8.193,2.515-12.118,4.04-20.261,15.338-20.261,28.113v44.477c0,3.958 3.208,7.166 7.166,7.166h91.006c3.958,0 7.166-3.208 7.166-7.166v-44.477c0-12.775-8.142-24.073-20.262-28.113z"/>
                                        <path class="st0" d="M22.751,177.89c0,16.496,13.421,29.917,29.917,29.917c16.497,0,29.918-13.421,29.918-29.917s-13.421-29.917-29.918-29.917   C36.172,147.973,22.751,161.394,22.751,177.89z"/>
                                        <path class="st0" d="m252.506,98.996c-2.451-0.734-5.212-0.235-7.275,1.579-3.185,2.799-3.498,7.651-0.699,10.836l10.496,11.944c1.458,1.658 3.559,2.609 5.767,2.609 2.208,0 4.31-0.951 5.767-2.609l10.496-11.944c2.799-3.185 2.486-8.037-0.699-10.836-2.377-2.089-5.681-2.441-8.368-1.165-1.562-16.77-8.096-32.506-18.923-44.826-2.799-3.185-7.65-3.499-10.836-0.699-3.185,2.799-3.498,7.651-0.699,10.836 8.282,9.423 13.425,21.404 14.973,34.275z"/>
                                        <path class="st0" d="m31.128,123.355c1.458,1.658 3.559,2.609 5.767,2.609 2.208,0 4.31-0.951 5.767-2.609l10.496-11.944c2.799-3.185 2.486-8.037-0.699-10.836-2.064-1.813-4.824-2.312-7.275-1.578 1.548-12.871 6.691-24.852 14.972-34.275 2.799-3.185 2.486-8.037-0.699-10.836-3.186-2.799-8.037-2.485-10.836,0.699-10.826,12.32-17.36,28.056-18.923,44.825-2.688-1.277-5.991-0.924-8.368,1.165-3.185,2.799-3.498,7.651-0.699,10.836l10.497,11.944z"/>
                                        <path class="st0" d="m154.621,69.633c-0.647-0.705-1.594-1.06-2.551-1.06h-7.14c-0.957,0-1.904,0.355-2.551,1.06-1.002,1.092-1.147,2.669-0.436,3.902l3.817,5.754-1.787,15.073 3.518,9.36c0.343,0.941 1.674,0.941 2.017,0l3.518-9.36-1.787-15.073 3.817-5.754c0.712-1.233 0.567-2.81-0.435-3.902z"/>
                                    </g>
                                </svg>
                                <span>Quản Lý Nhân Sự</span>
                            </a>
                            <ul
                                class="submenu {{ request()->is('workers*') || request()->is('add-workers*') || request()->is('edit-workers*') ? 'active' : '' }}">
                                {{-- @unlessrole('Công Nhân') --}}
                                <li
                                    class="submenu-item d-flex d-flex align-items-center ms-4 mb-1 {{Route::is('duty.index') || Route::is('duty.edit') ? 'active' : '' }}">
                                    <i class="fa-solid fa-list-check text-white"></i>
                                    <a href="{{route('duty.index')}}">Chức Vụ</a>
                                </li>
                                <li
                                    class="submenu-item d-flex d-flex align-items-center ms-4 mb-1 {{ Route::is('teams.index') || Route::is('teams.edit') ? 'active' : '' }}">
                                    <i class="fa-solid fa-people-group text-white"></i>
                                    <a href="{{ route('teams.index')}}">Tổ</a>
                                </li>
                                {{-- @endunlessrole --}}
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('workers.index') || Route::is('workers.add') || Route::is('workers.edit') ? 'active' : '' }}">
                                    <i class="fa-solid fa-user-plus text-white"></i>
                                    <a href="{{ route('workers.index')}}">Công Nhân</a>
                                </li>
                            </ul>
                        </li>
                        {{-- @endhasanyrole --}}
                        {{-- @hasanyrole('Admin|Quản Lý|Tổ Trưởng|Công Nhân') --}}
                        {{-- Quản Lý Công việc --}}
                        <li class="sidebar-item has-sub {{ request()->is('works*') || request()->is('edit-works*') || request()->is('add-works*') ||
                                request()->is('aworks*') || request()->is('edit-aworks*') ||
                                request()->is('workps*') || request()->is('add-workps*') || request()->is('edit-workps*') ||
                                request()->is('comments*') || request()->is('edit-comments*') ||
                                request()->is('diseaseT*') || request()->is('edit-diseaseT*') ? 'active' : '' }}">
                            <a href="#" class='sidebar-link {{ request()->is(' works*') || request()->is('edit-works*')
                                || request()->is('add-works*') ||
                                request()->is('workps*') || request()->is('add-workps*') ||
                                request()->is('edit-workps*') ||
                                request()->is('aworks*') || request()->is('edit-aworks*')||
                                request()->is('comments*') || request()->is('edit-comments*') ||
                                request()->is('diseaseT*') || request()->is('edit-diseaseT*') ? 'active' : '' }}'
                                onclick="toggleActive(this)">
                                <!-- <img src="/imgs/spade.png" width="25px" height="25px"> -->
                                <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="25px" x="0px" y="0px" viewBox="0 0 122.88 120.92" style="enable-background:new 0 0 122.88 120.92" xml:space="preserve"><style type="text/css">.st0{fill-rule:evenodd;clip-rule:evenodd;}</style><g><path class="st0" d="M79.98,94.86l3.23-3.23c0.1-0.1,0.26-0.1,0.36,0l0.78,0.78l5.78-4.13c-0.4-4.24,4.07-7.31,8.1-5.66l5.96-4.2 l0.89,1.09l-4.33,5.9c0.67,1.19,0.83,2.55,0.58,3.82l14.85,14.73c1.51-3.05,2.37-6.48,2.37-10.11c0-6.28-2.55-11.97-6.66-16.09 c-4.12-4.12-9.81-6.66-16.09-6.66c-6.28,0-11.97,2.55-16.09,6.66c-4.12,4.12-6.66,9.81-6.66,16.09s2.55,11.97,6.66,16.09 c4.12,4.12,9.81,6.66,16.09,6.66c6.28,0,11.97-2.55,16.09-6.66c0.22-0.22,0.44-0.45,0.66-0.68L96.86,93.7 c-0.54,0.09-1.12,0.09-1.73,0.01l-3.92,5.57l1.11,1.11c0.1,0.1,0.1,0.26,0,0.36l-3.23,3.23c-0.1,0.1-0.26,0.1-0.36,0l-8.76-8.76 C79.88,95.12,79.88,94.96,79.98,94.86L79.98,94.86z M86.25,23.86l-0.03,0.09c-6.47-1.21-15.81-1.84-25.66-1.72 c-9.96,0.11-20.49,0.98-29.17,2.76l-0.01-0.04C23.81-10.65,96.24-5.56,86.25,23.86L86.25,23.86z M44.15,62.42 c-4.4,3.08-8.99,4.22-13.47,5.05l6.41,18.16h32.89c-0.82,2.59-1.27,5.35-1.27,8.21c0,7.48,3.03,14.25,7.93,19.15 c4.9,4.9,11.67,7.93,19.15,7.93c7.48,0,14.25-3.03,19.15-7.93c0.41-0.41,0.8-0.82,1.18-1.26c4.38-4.52,6.76-11.71,6.76-17.9 c0-7.48-3.03-14.25-7.93-19.15c-4.9-4.9-11.67-7.93-19.15-7.93c-2.32,0-4.57,0.29-6.72,0.84c-3.97-0.4-8.09-0.72-11.02-2.24 c-1.34-0.83-2.51-1.99-3.59-3.46l-0.19-3c1.04-0.85,2.04-1.85,2.89-2.96c1.93-2.41,2.67-4.89,3.59-8.04c0.19-0.67,0.37-1.33,0.59-2 c1.82-0.19,3.41-2.22,4.37-4.74c0.52-1.41,0.93-3,1.04-4.41c0.15-1.48,0-2.85-0.52-3.78c-0.41-0.74-1.04-1.22-1.89-1.3 c-0.06-0.74,0.27-2.31,0.72-3.98c-6.13-1.1-15.03-1.67-24.5-1.56c-9.72,0.11-19.99,0.95-28.4,2.69l0.82,3.93 c-0.63,1.04-0.78,2.67-0.59,4.41c0.19,1.7,0.7,3.48,1.45,4.97c0.96,1.89,2.33,3.22,3.93,3.22c0.15,0.44,0.33,0.93,0.48,1.41 c1.3,3.82,2.26,6.71,4.59,9.45c0.67,0.82,1.41,1.56,2.19,2.22l-0.19,3.37C44.63,62,44.39,62.21,44.15,62.42L44.15,62.42z M71.94,60.07c-4.18,2.79-6.73,4.32-12.14,4.19c-5.26-0.08-8.01-1.86-12.22-4.52C47.26,77.31,72.37,78.36,71.94,60.07L71.94,60.07z M78.21,47.33c0.22-0.78,0.48-1.59,0.78-2.56c0.11-0.41,0.52-0.7,0.93-0.63c1.22,0.22,2.45-1.56,3.3-3.71 c0.48-1.3,0.85-2.7,0.96-3.96c0.11-1.19,0-2.22-0.33-2.85c-0.33-0.61-1.25-0.26-1.93-0.85c-3.51,9.31-34.11,13.52-46.63,0.7 c-0.44,0.7-0.52,1.96-0.37,3.37c0.19,1.48,0.63,3.11,1.3,4.41c0.78,1.52,1.78,2.56,2.78,2.3c0.41-0.11,0.85,0.11,1,0.52 c0.3,0.82,0.48,1.45,0.7,2.07C47.18,65.2,71.84,66.69,78.21,47.33L78.21,47.33z M28.14,91.38c1.45,0,2.63,1.18,2.63,2.63 c0,1.45-1.18,2.63-2.63,2.63c-1.45,0-2.63-1.18-2.63-2.63C25.52,92.56,26.69,91.38,28.14,91.38L28.14,91.38z M23.25,68.84 C14.98,70.72,7.71,74.8,3.63,92.75L0,106.64h19.67V89.45c0-2.11,1.72-3.83,3.83-3.83h4.09C27.42,78.97,24.1,71.99,23.25,68.84 L23.25,68.84z"/></g></svg>
                                <span>Công Việc</span>
                            </a>
                            <ul
                                class="submenu {{ request()->is('works*') || request()->is('workps*') || request()->is('comments*') ? 'active' : '' }}">
                                {{-- @unlessrole('Công Nhân') --}}
                                <li
                                    class="submenu-item d-flex d-flex align-items-center ms-4 mb-1 {{ Route::is('diseaseT.index') || Route::is('diseaseT.edit') ? 'active' : '' }}">
                                    <i class="fa-solid fa-list-check text-white"></i>
                                    <a href="{{ route('diseaseT.index')}}">Loại Bệnh</a>
                                </li>
                                <li
                                    class="submenu-item d-flex d-flex align-items-center ms-4 mb-1 {{ Route::is('aworks.index') || Route::is('aworks.edit') ? 'active' : '' }}">
                                    <i class="fa-solid fa-list-check text-white"></i>
                                    <a href="{{ route('aworks.index')}}">Loại Công Việc</a>
                                </li>
                                {{-- @endunlessrole --}}
                                <li
                                    class="submenu-item d-flex d-flex align-items-center ms-4 mb-1 {{ Route::is('works.index') || Route::is('works.add') || Route::is('works.edit') ? 'active' : '' }}">

                                    <i class="fa-solid fa-briefcase text-white"></i>
                                    <a href="{{ route('works.index')}}">Phân Công Công Việc</a>
                                </li>
                                {{-- @unlessrole('Công Nhân') --}}
                                <li
                                    class="submenu-item d-flex d-flex align-items-center ms-4 mb-1 {{ Route::is('workps.index') || Route::is('workps.add') || Route::is('workps.edit') ? 'active' : '' }}">
                                    <i class="fas fa-box-open text-white"></i>
                                    <a href="{{ route('workps.index')}}">Đề Xuất Vật Tư</a>
                                </li>
                                {{-- @endunlessrole --}}
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('comments.index') || Route::is('comments.edit') ? 'active' : '' }}">
                                    <i class="fas fa-clipboard-check text-white"></i>
                                    <a href="{{ route('comments.index')}}">Đánh Giá</a>
                                </li>
                                {{-- <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('outputs.index') ? 'active' : '' }}">
                                    <i class="fa-solid fa-industry text-white"></i>
                                    <a href="{{ route('outputs.index')}}">Sản Lượng</a>
                                </li> --}}
                            </ul>
                        </li>
                        {{-- @endhasrole --}}
                        {{-- Quản Lý cây bệnh --}}
                        {{-- @hasanyrole('Admin|Quản Lý|Tổ Trưởng|Công Nhân') --}}
                        <li class="sidebar-item has-sub {{ request()->is('diseaseplans*') || request()->is('add-diseaseplans*') ||  request()->is('edit-diseaseplans*') ||
                            request()->is('treatmentslips*') || request()->is('add-treatmentslips*') || request()->is('edit-treatmentslips*') ||
                            request()->is('materialproposals*') || request()->is('add-materialproposals*') || request()->is('edit-materialproposals*') ||
                            request()->is('treatmentslip*') ? 'active' : '' }}">
                            <a href="#" class='sidebar-link {{ request()->is(' diseaseplans*') ||
                                request()->is('add-diseaseplans*') || request()->is('edit-diseaseplans*') ||
                                request()->is('materialproposals*') || request()->is('add-materialproposals*') ||
                                request()->is('edit-materialproposals*') ||
                                request()->is('treatmentslips*') || request()->is('add-treatmentslips*') ||
                                request()->is('edit-treatmentslips*') ? 'active' : '' }}' onclick="toggleActive(this)">
                                <!-- <img src="/imgs/caybenh.png" width="25px" height="25px"> -->
                                 <svg width="24px" height="24px" viewBox="0 0 1024 1024" class="icon"  version="1.1" xmlns="http://www.w3.org/2000/svg">
                                    <path class="st0" d="M276.495468 361.957704c54.912387 0 98.996979-44.084592 98.996979-98.996979 0-54.912387-44.084592-98.996979-98.996979-98.996979C221.583082 163.963746 177.498489 208.048338 177.498489 262.960725c-0.773414 54.138973 44.084592 98.996979 98.996979 98.996979zM553.377644 556.858006c-44.858006 0-81.208459 36.350453-81.20846 81.208459S508.519637 719.274924 553.377644 719.274924s81.208459-36.350453 81.208459-81.208459c0.773414-44.858006-35.577039-81.208459-81.208459-81.208459z m231.250755-315.55287c-37.897281 0-68.833837 30.936556-68.833837 68.833837s30.936556 68.833837 68.833837 68.833837 68.833837-30.936556 68.833837-68.833837c0-38.670695-30.936556-68.833837-68.833837-68.833837zM291.963746 447.806647c0-33.256798-27.069486-60.326284-60.326284-60.326284s-60.326284 27.069486-60.326284 60.326284 27.069486 60.326284 60.326284 60.326284 60.326284-27.069486 60.326284-60.326284z m34.030212-26.296073c0 29.389728 23.202417 52.592145 52.592145 52.592145s52.592145-23.202417 52.592145-52.592145-23.202417-52.592145-52.592145-52.592145-52.592145 23.202417-52.592145 52.592145zM517.800604 531.335347c27.069486 0 48.725076-21.655589 48.725076-48.725075s-21.655589-48.725076-48.725076-48.725076-48.725076 21.655589-48.725075 48.725076c-0.773414 26.296073 21.655589 48.725076 48.725075 48.725075z m237.438067-315.55287c27.069486 0 48.725076-21.655589 48.725075-48.725075s-21.655589-48.725076-48.725075-48.725076-48.725076 21.655589-48.725076 48.725076 21.655589 48.725076 48.725076 48.725075z m-42.537765 398.308157c-27.069486 0-48.725076 21.655589-48.725075 48.725076s21.655589 48.725076 48.725075 48.725075 48.725076-21.655589 48.725076-48.725075-21.655589-48.725076-48.725076-48.725076z m-329.47432-448.58006c29.389728 0 52.592145-23.202417 52.592145-52.592145s-23.202417-52.592145-52.592145-52.592145-52.592145 23.202417-52.592145 52.592145c0 28.616314 23.975831 52.592145 52.592145 52.592145z m-41.76435 333.34139c-58.779456 0-106.731118 47.951662-106.731118 106.731118 0 58.779456 47.951662 106.731118 106.731118 106.731117C400.241692 711.540785 448.193353 663.589124 448.193353 604.809668c0-58.779456-47.951662-105.957704-106.731117-105.957704z m358.864048-240.531722c0-80.435045-64.966767-145.401813-145.401813-145.401813S409.522659 177.885196 409.522659 258.320242s64.966767 145.401813 145.401812 145.401812c80.435045 0.773414 145.401813-64.966767 145.401813-145.401812z m12.374622 130.706948c-55.685801 0-101.317221 45.63142-101.31722 101.317221 0 55.685801 45.63142 101.317221 101.31722 101.31722 55.685801 0 101.317221-45.63142 101.317221-101.31722 0-55.685801-44.858006-101.317221-101.317221-101.317221z" fill="#1ca538" />
                                    <path class="st0" d="M538.682779 744.797583h-53.365558l-6.960726 226.610272h66.513596l-6.187312-226.610272z" /></svg>
                                <span>Cây Bệnh</span>
                            </a>
                            <ul class="submenu {{ Route::is('diseaseplans.index') || Route::is('materialproposals.index') 
                                || Route::is('treatmentslips.index') ? 'active' : '' }}">
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('diseaseplans.index') || Route::is('diseaseplans.add') || Route::is('diseaseplans.edit') ? 'active' : '' }}">
                                    <i class="fas fa-file-medical text-white"></i>
                                    <a href="{{ route('diseaseplans.index')}}">Phiếu Cây Bệnh</a>
                                </li>
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('treatmentslips.index') || Route::is('treatmentslips.add') || Route::is('treatmentslips.edit') ? 'active' : '' }}">
                                    <i class="fas fa-stethoscope text-white"></i>
                                    <a href="{{ route('treatmentslips.index') }}">Phiếu Trị</a>
                                </li>
                                {{-- @unlessrole('Công Nhân') --}}
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('materialproposals.index') || Route::is('materialproposals.add') || Route::is('materialproposals.edit') ? 'active' : '' }}">
                                    <i class="fas fa-clipboard-check text-white"></i>
                                    <a href="{{ route('materialproposals.index') }}">Đề Xuất Vật Tư</a>
                                </li>
                                {{-- @endunlessrole --}}
                            </ul>
                        </li>
                        {{-- @endhasrole --}}
                        {{-- Quản Lý cây đỗ --}}
                        {{-- @hasanyrole('Admin|Quản Lý|Tổ Trưởng|Công Nhân') --}}
                        <li class="sidebar-item one-sub {{ request()->is('treesfelleds*') ? 'active' : '' }}">
                            <a href="{{ route('treesfelleds.index') }}" class='sidebar-link'
                                onclick="toggleActive(this)">
                                <!-- <img src="/imgs/caydo.png" alt="Cây gãy" width="22px" height="20px"> -->
                                <svg version="1.1" width="24px" height="24px" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                    viewBox="0 0 389.239 389.239" style="enable-background:new 0 0 389.239 389.239;" xml:space="preserve">
                                    <g>
                                        <path class="st0" d="M322.241,373.249l-44.209-83.604c-2.057-3.891-0.327-5.928,3.845-4.527l33.384,11.202c4.171,1.4,6.205-0.78,4.521-4.845
                                            l-28.826-69.53c-1.685-4.064,0.35-6.245,4.521-4.846L311,222.308c4.171,1.399,6.363-0.843,4.871-4.981l-39.844-110.529
                                            c-1.492-4.139-5.729-5.562-9.416-3.16l-98.453,64.125c-3.686,2.4-3.291,5.511,0.881,6.91l15.524,5.209
                                            c4.172,1.4,4.479,4.366,0.684,6.592l-64.934,38.068c-3.796,2.226-3.488,5.191,0.683,6.592l33.384,11.202
                                            c4.172,1.4,4.322,4.068,0.336,5.931L69.025,288.28c-3.986,1.861-3.836,4.529,0.336,5.93l104.247,34.98c0,0,3.021,1.395,1.162,3.862
                                            c-1.781,2.367-7.901,8.831-7.901,8.831c-2.338,2.615-3.909,6.729-3.909,10.234v26.621c0,5.789,4.711,10.5,10.5,10.5h35.187
                                            c5.79,0,10.5-4.711,10.5-10.5v-23.813c0-0.457,0.185-0.629,0.298-0.836c0,0,3.779-4.668,5.055-6.21
                                            c1.088-1.317,2.317-0.836,2.317-0.836l91.581,30.73C322.568,379.175,324.298,377.138,322.241,373.249z M209.129,343l-1.407,1.728
                                            c-2.139,2.631-3.576,6.672-3.576,10.061V371.5c0,0,0.316,2.738-2.601,2.738c-5.125,0-14.725,0-20.5,0
                                            c-3.5,0-3.086-2.738-3.086-2.738v-18.083c0-1.417,1.102-2.604,1.182-2.756l11.949-13.353c0,0,1.122-1.892,3.989-0.913
                                            c3.809,1.299,9.967,3.247,13.247,4.448C210.461,341.625,209.129,343,209.129,343z M287.597,351.619l-177.893-59.693
                                            c-4.172-1.4-4.322-4.068-0.336-5.931l85.691-40.014c3.986-1.862,3.836-4.53-0.336-5.93l-37.702-12.65
                                            c-4.171-1.4-4.479-4.366-0.683-6.592l64.934-38.068c3.795-2.226,3.488-5.191-0.684-6.592l-17.378-5.831
                                            c-4.172-1.4-4.568-4.511-0.881-6.911l56.594-36.861c3.688-2.4,7.925-0.979,9.417,3.16l22.903,63.537
                                            c1.492,4.139-0.7,6.381-4.871,4.98l-17.379-5.83c-4.172-1.4-6.206,0.78-4.52,4.845l28.826,69.528
                                            c1.685,4.064-0.35,6.245-4.52,4.846l-37.702-12.65c-4.171-1.4-5.901,0.637-3.845,4.526l44.209,83.604
                                            C293.498,350.982,291.768,353.019,287.597,351.619z"/>
                                        <path class="st0" d="M98.492,87.688c0,0,35.948-6.434,47.501-10.179c6.578-2.133,4.286,4.137,4.286,4.137l-30.875,60.478
                                            c-1.884,3.689-0.42,8.207,3.269,10.09c1.092,0.558,2.257,0.822,3.404,0.822c2.729-0.001,5.36-1.495,6.686-4.092l39.127-76.641
                                            c1.818-3.563,1.595-7.394-0.598-10.247c-2.191-2.853-5.831-4.054-9.747-3.22c0,0-32.169,6.626-42.814,9.174
                                            c-8.493,2.033-6.281-3.271-6.281-3.271l34.061-53.194c2.233-3.488,1.216-8.127-2.272-10.36c-3.487-2.233-8.127-1.218-10.36,2.273
                                            L88.852,73.779c-2.245,3.506-2.329,7.412-0.223,10.45C90.735,87.268,94.426,88.559,98.492,87.688z"/>
                                    </g>
                                </svg>
                                <span>Cây Gãy/Đổ</span>
                            </a>
                        </li>
                        {{-- @endhasanyrole --}}

                        {{-- Quản Lý kho --}}
                        {{-- @hasanyrole('Admin|Quản Lý Kho|Quản Lý') --}}
                        <li class="sidebar-item has-sub {{ request()->is('units*') || request()->is('edit-units*') 
                            || request()->is('warehouses*') || request()->is('edit-warehouses*') 
                            || request()->is('categories*') || request()->is('edit-categories*')
                            || request()->is('products*') || request()->is('edit-products*')
                            || request()->is('decomposes*') || request()->is('add-decomposes*') || request()->is('edit-decomposes*')
                            || request()->is('pwarehouses*') || request()->is('add-pwarehouses*') || request()->is('edit-pwarehouses*') 
                            || request()->is('outputs*') || request()->is('add-outputs*') || request()->is('edit-outputs*') 
                            || request()->is('stocks*') || request()->is('add-stocks*') || request()->is('edit-stocks*')
                            || request()->is('stocks-history*') || request()->is('reports/inventory/history*')
                            ? 'active' : '' }}">
                            <a href="#" class='sidebar-link {{ request()->is(' units*') || request()->is('edit-units*')
                                || request()->is('warehouses*') || request()->is('edit-warehouses*')
                                || request()->is('products*') || request()->is('edit-products*')
                                || request()->is('decomposes*') || request()->is('add-decomposes*') ||
                                request()->is('edit-decomposes*')
                                || request()->is('categories*') || request()->is('edit-categories*')
                                || request()->is('pwarehouses*') || request()->is('add-pwarehouses*') ||
                                request()->is('edit-pwarehouses*')
                                || request()->is('stocks*') || request()->is('add-stocks*') ||
                                request()->is('edit-stocks*') || request()->is('outputs*')
                                || request()->is('outputs*') || request()->is('add-outputs*') ||
                                request()->is('edit-outputs*') || request()->is('stocks-history*')
                                || request()->is('reports/inventory/history*')
                                ? 'active' : '' }} '
                                onclick="toggleActive(this)">
                                {{-- <i class="fa-solid fa-warehouse-full"></i> --}}
                                <!-- License: CC0 License. Made by SVG Repo: https://www.svgrepo.com/svg/475440/tree -->
                                <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" width="24px"
                                    height="24px" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                    viewBox="0 0 463 463" style="enable-background:new 0 0 463 463;"
                                    xml:space="preserve">
                                    <g>
                                        <path class="st0"
                                            d="M455.5,372H447V206.133l3.655,3.093c1.409,1.192,3.129,1.774,4.841,1.774c2.13,0,4.246-0.902,5.729-2.655
                                            c2.675-3.162,2.281-7.895-0.881-10.57l-104-88c-0.847-0.716-1.841-1.235-2.912-1.521l-120-32c-1.267-0.338-2.599-0.338-3.865,0
                                            l-120,32c-1.071,0.286-2.065,0.805-2.912,1.521l-104,88c-3.162,2.676-3.556,7.408-0.881,10.57c2.676,3.162,7.408,3.558,10.57,0.881
                                            L16,206.133V372H7.5c-4.142,0-7.5,3.358-7.5,7.5s3.358,7.5,7.5,7.5h448c4.142,0,7.5-3.358,7.5-7.5S459.642,372,455.5,372z
                                            M30.759,193.644l84.3-71.331L231.5,91.262l116.441,31.051l84.3,71.331c-0.152,0.595-0.241,1.214-0.241,1.856V372h-41V219.5
                                            c0-4.142-3.358-7.5-7.5-7.5h-304c-4.142,0-7.5,3.358-7.5,7.5V372H31V195.5C31,194.858,30.911,194.239,30.759,193.644z M376,276H87
                                            v-17h289V276z M87,291h289v17H87V291z M376,244H87v-17h289V244z M87,323h289v17H87V323z M87,372v-17h289v17H87z" />
                                        <path class="st0" d="M215.5,187h32c4.142,0,7.5-3.358,7.5-7.5v-32c0-4.142-3.358-7.5-7.5-7.5h-32c-4.142,0-7.5,3.358-7.5,7.5v32
		                                    C208,183.642,211.358,187,215.5,187z M223,155h17v17h-17V155z" />
                                        <path class="st0" d="M151.5,187h32c4.142,0,7.5-3.358,7.5-7.5v-32c0-4.142-3.358-7.5-7.5-7.5h-32c-4.142,0-7.5,3.358-7.5,7.5v32
		                                    C144,183.642,147.358,187,151.5,187z M159,155h17v17h-17V155z" />
                                        <path class="st0" d="M279.5,187h32c4.142,0,7.5-3.358,7.5-7.5v-32c0-4.142-3.358-7.5-7.5-7.5h-32c-4.142,0-7.5,3.358-7.5,7.5v32
		                                    C272,183.642,275.358,187,279.5,187z M287,155h17v17h-17V155z" />
                                    </g>
                                </svg>
                                <span>Quản Lý Kho</span>
                            </a>
                            <ul
                                class="submenu {{ Route::is('all_units') || request()->is('all_warehouses') || request()->is('all_categories') || request()->is('all_decomposes') || request()->is('all_pwarehouses') ? 'active' : '' }}">
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('warehouses.index') || Route::is('units.edit') || Route::is('categories.edit')? 'active' : '' }}">
                                    <i class="fa-sharp-duotone fa-solid fa-warehouse-full text-white"></i>
                                    <a href="{{route('warehouses.index')}}">Kho</a>
                                </li>
                                {{-- <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('categories.index') || Route::is('categories.edit') ? 'active' : '' }}">

                                    <i class="fa-solid fa-list-dropdown text-white"></i>
                                    <a href="{{route('categories.index')}}">Danh Mục Vật Tư</a>
                                </li>
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('units.index') || Route::is('units.edit') ? 'active' : '' }}">
                                    <i class="fas fa-box-open text-white"></i>
                                    <a href="{{ route('units.index')}}">Đơn Vị Vật Tư</a>
                                </li> --}}
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('products.index') || Route::is('products.edit') ? 'active' : '' }}">
                                    <span><i class="fa-sharp fa-solid fa-list-dropdown text-white"></i></span>
                                    <a href="{{route('products.index')}}">Danh Sách Vật Tư</a>
                                </li>
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{Route::is('pwarehouses.index') || Route::is('pwarehouses.add') || Route::is('pwarehouses.edit') ? 'active' : ''}}">
                                    <i class="fa-sharp fa-solid fa-boxes-stacked text-white"></i>
                                    <a href="{{route('pwarehouses.index')}}">Phiếu Kho</a>
                                </li>
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('decomposes.index') || Route::is('decomposes.add') || Route::is('decomposes.edit') ? 'active' : '' }}">
                                    <i class="fa-solid fa-industry text-white"></i>
                                    <a href="{{route('decomposes.index')}}">Phân Rã Vật Tư</a>
                                </li>
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('outputs.index') || Route::is('outputs.add') || Route::is('outputs.edit') ? 'active' : '' }}">
                                    <i class="fa-solid fa-cash-register text-white"></i>
                                    <a href="{{route('outputs.index')}}">Thu Mua Sản Lượng</a>
                                </li>
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('stocks.index') || Route::is('stocks.indexhts') || Route::is('stocks.edit') ? 'active' : '' }}">
                                    <i class="fa-regular fa-garage-car text-white"></i>
                                    <a href="{{route('stocks.index')}}">Tồn Kho</a>
                                </li>
                                <li
                                    class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('inv.history') ? 'active' : '' }}">
                                    <i class="fa-regular fa-file-chart-pie text-white"></i>
                                    <a href="{{route('inv.history')}}">Báo Cáo Tồn Kho</a>
                                </li>
                            </ul>
                        </li>
                        {{-- @endhasanyrole --}}

                        {{-- Quản Lý Tài Khoản --}}
                        {{-- @hasanyrole('Admin|Quản Lý Tài Khoản') --}}
                        <li class="sidebar-item has-sub {{ request()->is('add-permissions*') || request()->is('edit-permissions*') || request()->is('give-permission*') || request()->is('all-permissions*') 
                                || request()->is('add-roles*') || request()->is('edit-roles*') || request()->is('all-roles*')
                                || request()->is('add-users*') || request()->is('edit-users*') || request()->is('all-users*')
                            ? 'active' : '' }}">
                            {{-- <a href="/account" class='sidebar-link '> --}}
                                <a href="#" class='sidebar-link {{ request()->is(' add-permissions*') ||
                                    request()->is('edit-permissions*') || request()->is('give-permission*') ||
                                    request()->is('all-permissions*')
                                    || request()->is('add-roles*') || request()->is('edit-roles*') ||
                                    request()->is('all-roles*')
                                    || request()->is('add-users*') || request()->is('edit-users*') ||
                                    request()->is('all-users*') ? 'active' : '' }}'
                                    onclick="toggleActive(this)">
                                    <!-- <i class="fa-solid fa-user"></i> -->
                                    <svg width="24px" height="24px" viewBox="0 0 24 24" id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg"><circle class="st0" cx="12" cy="7.25" r="5.73"/>
                                        <path class="st0" d="M1.5,23.48l.37-2.05A10.3,10.3,0,0,1,12,13h0a10.3,10.3,0,0,1,10.13,8.45l.37,2.05"/>
                                    </svg>
                                    <span>Thông Tin Tài Khoản</span>
                                </a>
                                <ul class="submenu {{ Route::is('all.permissions') ||
                                    Route::is('all.roles') ||
                                    Route::is('all.users') ||
                                    Route::is('show.per') ? 'active' : '' }}">
                                    <li
                                        class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('all.roles') || Route::is('show.roles') || Route::is('show.per') ? 'active' : '' }}">
                                        <i class="bi bi-grid-fill text-white"></i>
                                        <a href=" {{ route('all.roles') }}">Vai Trò</a>
                                    </li>
                                    <li
                                        class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('all.permissions') ||Route::is('show.permissions') ? 'active' : '' }}">
                                        <i class="bi bi-grid-fill text-white"></i>
                                        <a href=" {{ route('all.permissions') }}">Quyền</a>
                                    </li>
                                    <li
                                        class="submenu-item d-flex align-items-center ms-4 mb-1 {{ Route::is('all.users') || Route::is('show.users') ? 'active' : '' }}">
                                        <i class="fa-solid fa-octagon-plus text-white"></i>
                                        <a href=" {{ route('all.users') }}">Tài Khoản</a>
                                    </li>
                                </ul>
                        </li>
                        {{-- @endhasanyrole --}}
                        {{-- @hasanyrole('Admin|Cấu Hình Trang Chủ|Cấu Hình Đăng Nhập|Cấu Hình Map') --}}
                        <li class="sidebar-item one-sub {{ request()->is('setting*') 
                            || request()->is('check-login*') || request()->is('check-action*') ? 'active' : '' }}">
                            <a href="{{ route('setting.index') }}" class='sidebar-link' onclick="toggleActive(this)">
                                <!-- <i class="fa-solid fa-gear"></i> -->
                                <svg fill="#00b560" width="24px" height="24px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>Account Settings</title>
                                <path class="st0" d="M9.6,3.32a3.86,3.86,0,1,0,3.86,3.85A3.85,3.85,0,0,0,9.6,3.32M16.35,11a.26.26,0,0,0-.25.21l-.18,1.27a4.63,4.63,0,0,0-.82.45l-1.2-.48a.3.3,0,0,0-.3.13l-1,1.66a.24.24,0,0,0,.06.31l1,.79a3.94,3.94,0,0,0,0,1l-1,.79a.23.23,0,0,0-.06.3l1,1.67c.06.13.19.13.3.13l1.2-.49a3.85,3.85,0,0,0,.82.46l.18,1.27a.24.24,0,0,0,.25.2h1.93a.24.24,0,0,0,.23-.2l.18-1.27a5,5,0,0,0,.81-.46l1.19.49c.12,0,.25,0,.32-.13l1-1.67a.23.23,0,0,0-.06-.3l-1-.79a4,4,0,0,0,0-.49,2.67,2.67,0,0,0,0-.48l1-.79a.25.25,0,0,0,.06-.31l-1-1.66c-.06-.13-.19-.13-.31-.13L19.5,13a4.07,4.07,0,0,0-.82-.45l-.18-1.27a.23.23,0,0,0-.22-.21H16.46M9.71,13C5.45,13,2,14.7,2,16.83v1.92h9.33a6.65,6.65,0,0,1,0-5.69A13.56,13.56,0,0,0,9.71,13m7.6,1.43a1.45,1.45,0,1,1,0,2.89,1.45,1.45,0,0,1,0-2.89Z"/></svg>
                                <span>Cài đặt</span>
                            </a>
                        </li>
                        {{-- @endhasanyrole --}}
                        <!-- <li class="sidebar-item" style="margin-left: 25%;margin-top: 25px;">
                            <button class="btn btn-sm btn-dx"
                                style="border-radius: 7px;background-color: rgb(206, 43, 43);">
                                <a href="#" class="sidebar-link"
                                    style="color: #fff !important;padding: 0 0 0 0 !important;"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fa-solid fa-right-from-bracket" style="color: #fff"></i> <span
                                        style="margin-left: 0.2rem !important;">Đăng Xuất</span>
                                </a>
                            </button>
                            <form id="logout-form" action="/logout" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li> -->
                    </ul>
                </div>

                <style>
                    .text-green {
                        color: #22573e !important
                    }

                    .search-box {
                        padding: 1rem;
                    }

                    .search-input {
                        width: 100%;
                        padding: 0.75rem 1rem 0.75rem 2.5rem;
                        border: 1px solid #d1d5db;
                        border-radius: 0.5rem;
                        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z'/%3e%3c/svg%3e");
                        background-position: 0.75rem center;
                        background-repeat: no-repeat;
                        background-size: 1rem;
                    }

                    .sidebar-item.one-sub .submenu {
                        display: none;
                    }

                    .sidebar-item.one-sub.active .submenu {
                        display: block !important;
                    }

                    .sidebar-item.has-sub .submenu {
                        display: none;
                    }

                    .sidebar-item.has-sub.active .submenu {
                        display: block !important;
                    }

                    .submenu-item.active {
                        color: #000000;
                        font-weight: bold;
                    }

                    .submenu-item.active i {
                        color: #000000;
                    }

                    #sidebar .sidebar-wrapper .menu .sidebar-link {
                        color: #ffffff;
                        border-radius: 0;
                        padding: 1rem 2rem;
                        font-weight: 700;
                    }

                    #sidebar .sidebar-wrapper .menu .sidebar-link i,
                    .sidebar-wrapper .menu .sidebar-link svg {
                        /* color: #22573e; */
                        color: white;
                    }

                    #sidebar .sidebar-wrapper .menu {
                        padding: 1rem 0;
                    }

                    #sidebar .sidebar-wrapper .menu .sidebar-item.active .sidebar-link {
                        /* background-color: transparent; */
                        background-color: rgb(255 255 255);
                        border-radius: 10px;
                        margin-bottom: 3px;
                    }

                    #sidebar .sidebar-wrapper .menu .sidebar-item.has-sub .sidebar-link:after {

                        content: "\f107";
                        font-weight: 600;
                        font-family: "Font Awesome 6 Pro";
                    }

                    #sidebar .sidebar-wrapper .menu .sidebar-title {
                        padding: 0 1rem;
                        margin: 0;
                        color: #fff;
                    }

                    #sidebar .sidebar-wrapper .menu .submenu .submenu-item a {
                        color: #ffffff;
                        padding: 0.7rem 10px;
                        font-size: 13px;
                        font-weight: 700;
                    }

                    #sidebar .sidebar-wrapper .menu .sidebar-link {
                        padding: 0.5rem 1rem;
                    }

                    .sidebar-wrapper {
                        width: 245px;
                    }

                    #main2 {
                        margin-left: 240px;
                        /* padding: 10px; */
                                margin-top: 46px;
                    }

                    /* Mobile (< 900px): sidebar hidden by default, overlay mode */
                    @media screen and (max-width: 899px) {
                        #main2 { margin-left: 0 !important; }
                        #sidebar:not(.active) .sidebar-wrapper { left: -300px !important; }
                    }

                    /* Desktop (>= 900px): push mode */
                    @media screen and (min-width: 900px) {
                        #sidebar .sidebar-wrapper {
                            transition: left 0.3s ease;
                            left: 0 !important;
                        }

                        html.sidebar-closed #sidebar .sidebar-wrapper {
                            left: -300px !important;
                        }

                        #main2 {
                            margin-left: 245px !important;
                            transition: margin-left 0.3s ease;
                        }

                        html.sidebar-closed #main2 {
                            margin-left: 0 !important;
                        }
                    }

                    ul.submenu {
                        /* background: #F3FFF2; */
                    }

                    #sidebar .sidebar-wrapper .menu .submenu .submenu-item.active>a {
                        color: #00b560;
                        font-weight: 700;
                    }

                    .submenu-item.active a::after {
                        content: "|";
                        color: #00b560;
                        position: absolute;
                        right: 0;
                        top: 50%;
                        transform: translateY(-50%);
                        font-weight: bold;
                    }

                    .sidebar-wrapper .menu .sidebar-link {

                        font-size: 15px;

                    }

                    .sidebar-header.position-relative {
                        padding: 0.1rem;
                    }

                    .sidebar-link::after {
                        transition: transform 0.3s ease;
                        display: inline-block;
                        transform: rotate(0deg);
                    }

                    .sidebar-item.has-sub.active>.sidebar-link::after {
                        transform: translateY(-10%) rotate(180deg);
                    }
                </style>
                <button class="sidebar-toggler BtnOut x"><i data-feather="x"></i></button>
            </div>
        </div>
        <div class="" id="main2">
            @yield('content')
        </div>
    </div>
    <script src="/mazer-1.0.0/dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="/mazer-1.0.0/dist/assets/js/bootstrap.bundle.min.js"></script>

    <script src="/mazer-1.0.0/dist/assets/vendors/apexcharts/apexcharts.js"></script>
    <script src="/mazer-1.0.0/dist/assets/js/pages/dashboard.js"></script>

    <script src="/mazer-1.0.0/dist/assets/js/main.js"></script>
    <script src="/js/certificate.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    {{-- DataTable --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
</body>


<script>
    function toggleActive(element) {
        element.classList.toggle("active");
    }
</script>
<style>
    .dt-orderable-none .dt-column-order {
        display: none !important;
    }

    .sidebar-item .submenu {
        display: none;
    }

    .sidebar-item.active .submenu {
        display: block;
    }

    .sidebar-item.active .sidebar-link {
        background-color: #f0f0f0;
        color: #000;
    }

    .BtnOut {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        width: 45px;
        height: 45px;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition-duration: .3s;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.199);
        background-color: rgb(117 1 2);
    }

    .sign {
        width: 100%;
        transition-duration: .3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sign svg {
        width: 17px;
    }

    .sign svg path {
        fill: white;
    }

    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 1px solid #dce7f1;
        border-radius: 4px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #444;
        line-height: 37px;
    }

    .select2-container .select2-selection--multiple {
        min-height: 37px !important;
    }

    .select2-search__field {
        height: 22px !important;
    }

    .select2-container--default .select2-selection--multiple {
        border: 1px solid #d1d5db !important;

    }

    .select2-container--default .select2-selection--single {
        height: 37px !important;
    }

    .swal-footer {
        text-align: center !important;
    }

    .datepicker-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }

    .calendar-icon {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        cursor: pointer;
        color: #555;
    }

    .calendar-icon:hover {
        color: #000;
    }

    .page-content {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .page-title {
        color: #059669;
        font-size: 1.2rem;
        font-weight: bold;
    }

    /* Responsive datatable */
    table.dataTable td,
    table.dataTable th {
        white-space: normal !important;
        word-wrap: break-word;

    }

    table.dataTable.dtr-column>tbody>tr>td.dtr-control:before,
    table.dataTable.dtr-column>tbody>tr>th.dtr-control:before,
    table.dataTable.dtr-column>tbody>tr>td.control:before,
    table.dataTable.dtr-column>tbody>tr>th.control:before {
        box-sizing: border-box !important;
        content: "+" !important;
        background-color: #31b131 !important;
        border-radius: 50% !important;
        color: white !important;
        display: inline-block !important;
        text-align: center !important;
        width: 22px !important;
        height: 22px !important;
        border: .1em solid white !important;
        box-shadow: 0 0 .2em #444 !important;
        font-size: 13px !important;
    }


    table.dataTable.dtr-column>tbody>tr.dtr-expanded td.dtr-control:before,
    table.dataTable.dtr-column>tbody>tr.dtr-expanded th.dtr-control:before,
    table.dataTable.dtr-column>tbody>tr.dtr-expanded td.control:before,
    table.dataTable.dtr-column>tbody>tr.dtr-expanded th.control:before {
        content: "-" !important;
        background-color: #d33333 !important;
        box-sizing: border-box !important;
        border-radius: 50% !important;
        color: white !important;
        display: inline-block !important;
        text-align: center !important;
        width: 22px !important;
        border: .1em solid white !important;
        box-shadow: 0 0 .2em #444 !important;
        font-size: 13px !important;
    }

    /* button-container  */
    #buttons-container {
        /* visibility: hidden; */
        padding-bottom: 4px;
    }

    /* custom input type file  */
    .avatar-img {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #22573E;
        transition: 0.3s;
    }

    /* .dropdown-custom {
        position: relative;
        display: inline-block;
    }

    .dropdown-toggle-custom {
        background: none;
        border: none;
        cursor: pointer;
        outline: none;
    } */

    .dropdown-menu-custom {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        background-color: #fff;
        border: 1px solid #ccc;
        border-radius: 4px;
        min-width: 120px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        z-index: 1000;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .dropdown-menu-custom.show {
        display: block;
    }

    .dropdown-menu-custom li {
        padding: 8px 12px;
    }

    .choose-file-btn {
        background-color: #E6EDF7;
        border-color: #E6EDF7;
        color: #7E8B91;
    }

    .file-name {
        background-color: white !important;
        cursor: pointer;
    }
    .st0 {
        fill: white; 
    }
    .sidebar-wrapper .menu .sidebar-item.active .sidebar-link i, .sidebar-wrapper .menu .sidebar-item.active .sidebar-link .st0{
        fill: #00b560;
        color: #00b560;
    }
    .sidebar-wrapper::-webkit-scrollbar {
        display: none;
    }

    .sidebar-wrapper {
        -ms-overflow-style: none;  
        scrollbar-width: none;     
    }
    .container-fluid{
        padding: 0rem !important;
    }
</style>

@if (Session::has('message'))
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script>
    swal("Thông báo", "{{ Session::get('message') }}", 'success', {
            button: true,
            button: "OK",
            timer: 3000,
            dangerMode: true,
        });
</script>
@php
Session::put('message', null);
@endphp
@elseif(Session::has('error'))
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script>
    swal("Thông báo", "{{ Session::get('error') }}", 'error', {
            button: true,
            button: "OK",
            timer: 15000,
            dangerMode: true,
        });
</script>
@php
Session::put('error', null);
@endphp
@endif

<script>
    $(window).on('load', function() {
        $('.loading-wrapper').fadeOut('slow');
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {

    /* 1. GHI NHỚ mục one-sub đang ACTIVE lúc page load */
    const currentActiveOneSub = document.querySelector(
        '.sidebar-item.one-sub.active'
    );

    /* 2. Xử lý cho menu đa cấp (.has-sub) */
    const hasSubLinks = document.querySelectorAll(
        '.sidebar-item.has-sub > .sidebar-link'
    );

    hasSubLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();               // chỉ bung/thu menu, không chuyển trang

            /* 2a. Bỏ active các .has-sub khác */
            hasSubLinks.forEach(other => {
                if (other !== this) {
                    other.parentElement.classList.remove('active');
                }
            });

            /* 2b. Toggle chính nó */
            this.parentElement.classList.toggle('active');

            /* 2c. KHÔNG xoá, mà đảm bảo trang hiện tại vẫn sáng */
            if (currentActiveOneSub) {
                currentActiveOneSub.classList.add('active');
            }
        });
    });

    /* 3. KHÔNG gắn listener cho .one-sub → click là chuyển trang bình thường */
});
</script>

{{-- has-one sub --}}
{{-- <script>
    document.addEventListener("DOMContentLoaded", function() {
        const sidebarLinks = document.querySelectorAll(".sidebar-item.has-sub > .sidebar-link");

        sidebarLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const parentItem = this.parentElement;
                const isCurrentlyActive = parentItem.classList.contains('active');

                // Đóng tất cả submenu khác trước khi mở submenu đang click
                sidebarLinks.forEach(otherLink => {
                    if (otherLink.parentElement !== parentItem) {
                        otherLink.parentElement.classList.remove("active");
                    }
                });

                // Toggle submenu hiện tại
                if (isCurrentlyActive) {
                    parentItem.classList.remove("active");
                } else {
                    parentItem.classList.add("active");
                }
            });
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sidebarLinks = document.querySelectorAll(".sidebar-item.one-sub > .sidebar-link");

        sidebarLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const parentItem = this.parentElement;
                const isCurrentlyActive = parentItem.classList.contains('active');

                // Đóng tất cả submenu khác trước khi mở submenu đang click
                sidebarLinks.forEach(otherLink => {
                    if (otherLink.parentElement !== parentItem) {
                        otherLink.parentElement.classList.remove("active");
                    }
                });

                // Toggle submenu hiện tại
                if (isCurrentlyActive) {
                    parentItem.classList.remove("active");
                } else {
                    parentItem.classList.add("active");
                }
            });
        });
    });
</script> --}}

<script>
    const menu = document.querySelector("#sidebar");
    const icon = document.querySelector(".burger-btn");
    const wrapper = document.querySelector(".sidebar-wrapper");

    icon.addEventListener("click", (e) => {
        e.stopPropagation();
        menu.classList.add("active");
    });

    document.addEventListener("click", (e) => {
        if (!wrapper.contains(e.target) && menu.classList.contains("active") && window.innerWidth < 1200) {
            menu.classList.remove("active");
        }
    });
</script>
<script>
    function initDateTimePicker(selector) {
        const input = document.querySelector(selector);
        console.log("Selector:", selector); // Kiểm tra giá trị trước khi truyền vào
        if (!input) return; // Kiểm tra nếu không tìm thấy input

        const wrapper = input.closest(".datepicker-wrapper"); // Tìm div bọc input
        const icon = wrapper?.querySelector(".calendar-icon"); // Tìm icon trong wrapper

        // Khởi tạo DateTimePicker
        const picker = new tempusDominus.TempusDominus(input, {
            localization: {
                format: "dd/MM/yyyy", // Hiển thị ngày/tháng/năm
                locale: "vi",
                dayViewHeaderFormat: {
                    month: '2-digit',
                    year: 'numeric'
                }
            },
            display: {
                viewMode: "calendar",
                components: {
                    clock: false,
                    date: true,
                    month: true,
                    year: true
                }
            }
        });

        // Khi click vào icon -> Mở DatePicker
        if (icon) {
            icon.addEventListener("click", function(event) {
                event.stopPropagation(); // Ngăn sự kiện lan ra ngoài
                if (picker.display.isVisible) {
                    picker.hide();
                } else {
                    picker.show();
                }
            });
        }
    }
    document.addEventListener("DOMContentLoaded", function() {
        // // Khởi tạo DatePicker cho tất cả input có class .datetimepicker
        document.querySelectorAll(".datetimepicker").forEach((element) => {
            initDateTimePicker(`#${element.id}`);
        });
    });
    document.querySelectorAll(".datetimepicker").forEach(function(input) {
        input.addEventListener("keydown", function(event) {
            if (event.key === "Backspace" || event.key === "Delete") {
                this.value = "";
                this.dispatchEvent(new Event("change"));
            }
        });
    });
</script>
@if (session('toast_error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
            Toast.fire({
                icon: 'error',
                title: '{{ session('toast_error') }}'
            });
            // Hoặc dùng SweetAlert2:
            // Swal.fire('Lỗi', '{{ session('toast_error') }}', 'error');
        });
</script>
@endif
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Khởi tạo Tempus Dominus với hỗ trợ mobile tốt hơn
        const id = document.getElementById("delivery_month");
        if (!id) return;
        const picker = new tempusDominus.TempusDominus(id, {
            localization: {
                format: 'MM/yyyy',
                locale: 'vi',

            },
            display: {
                viewMode: 'months', // Chỉ hiển thị tháng
                components: {
                    clock: false, // Ẩn giờ phút
                    date: false, // Ẩn ngày, chỉ chọn tháng
                    month: true, // Hiển thị tháng
                    year: true // Hiển thị năm
                }
            }
        });
        const icon = document.querySelector(".calendar-icon");

        if (icon) {
            icon.addEventListener("click", function(event) {
                event.stopPropagation(); // Ngăn sự kiện lan ra ngoài
                if (picker.display.isVisible) {
                    picker.hide();
                } else {
                    picker.show();
                }
            });
        }
        document.getElementById("delivery_month").addEventListener("keydown", function(event) {
            if (event.key === "Backspace" || event.key === "Delete") {
                this.value = "";
                this.dispatchEvent(new Event("change"));
            }
        });
    });
</script>
{{-- custom input type file --}}
<script>
    // Lấy tất cả các phần tử theo class
    let fileInputs = document.querySelectorAll(".import_excel");
    let fileNameInputs = document.querySelectorAll(".file-name");
    let chooseFileBtns = document.querySelectorAll(".choose-file-btn");

    // Cập nhật tên file vào ô text sau khi người dùng chọn tệp
    fileInputs.forEach((fileInput, index) => {
        fileInput.addEventListener("change", function() {
            let fileName = this.files.length > 0 ? this.files[0].name : "Không có tệp nào được chọn";
            fileNameInputs[index].value = fileName;
        });
    });

    // Khi click vào ô text, sẽ tự động kích hoạt input file
    fileNameInputs.forEach((fileNameInput, index) => {
        fileNameInput.addEventListener("click", function() {
            fileInputs[index].click();
        });
    });

    // Khi click vào label "Chọn tệp", kích hoạt input file
    chooseFileBtns.forEach((chooseFileBtn, index) => {
        chooseFileBtn.addEventListener("click", function() {
            fileInputs[index].click();
        });
    });
</script>
<!-- Tải ngôn ngữ tiếng Việt của Select2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/i18n/vi.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    // Dropdown handling removed to rely on Bootstrap
});
</script>
<link rel="stylesheet" href="https://js.arcgis.com/4.32/esri/themes/light/main.css">

<script src="https://js.arcgis.com/4.32/"></script>

</html>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const headerToggle = document.getElementById("header-toggle-btn");
        const sidebar = document.getElementById("sidebar");
        const wrapper = document.querySelector(".sidebar-wrapper");
        const overlay = document.querySelector(".sidebar-overlay");

        if (headerToggle && sidebar) {
            headerToggle.addEventListener("click", function(e) {
                e.stopPropagation();
                if (window.innerWidth >= 900) {
                    // Desktop/Tablet: toggle via a dedicated html class 
                    document.documentElement.classList.toggle("sidebar-closed");
                } else {
                    // Mobile: toggle active class
                    sidebar.classList.toggle("active");
                    if (overlay) overlay.classList.toggle("active");
                }
            });

            // Close sidebar when clicking overlay
            if (overlay) {
                overlay.addEventListener("click", function() {
                    sidebar.classList.remove("active");
                    overlay.classList.remove("active");
                });
            }

            // Mobile: close sidebar when clicking outside (backup)
            document.addEventListener("click", function(e) {
                if (window.innerWidth < 900 &&
                    sidebar.classList.contains("active") &&
                    !wrapper.contains(e.target) &&
                    !headerToggle.contains(e.target)) {
                    sidebar.classList.remove("active");
                    if (overlay) overlay.classList.remove("active");
                }
            });
        }
    });
</script>