<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode">


<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Dreams POS is a powerful Bootstrap based Inventory Management Admin Template designed for businesses, offering seamless invoicing, project tracking, and estimates.">
    <meta name="keywords"
        content="inventory management, admin dashboard, bootstrap template, invoicing, estimates, business management, responsive admin, POS system">
    <meta name="author" content="Dreams Technologies">
    <meta name="robots" content="index, follow">
    <title> POS - Inventory Management & Admin Dashboard Template</title>

    <script src="assets/js/theme-script.js" type="871befbf423e658d0836aa2c-text/javascript"></script>
    <!-- Favicon -->
    {{-- <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}"> --}}

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/apple-touch-icon.png') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}">

    <!-- Animation CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">

    <!-- Daterangepicker CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/daterangepicker/daterangepicker.css') }}">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css') }}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Color Picker CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/@simonwep/pickr/themes/nano.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">


    @stack('styles')



</head>

<body>
    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>
    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <div class="header">
            <div class="main-header">
                <!-- Logo -->
                <div class="header-left active">
                    {{-- <a href="index.html" class="logo logo-normal">
						<img src="assets/img/logo.svg" alt="Img">
					</a>
					<a href="index.html" class="logo logo-white">
						<img src="assets/img/logo-white.svg" alt="Img">
					</a>
					<a href="index.html" class="logo-small">
						<img src="assets/img/logo-small.png" alt="Img">
					</a> --}}
                </div>
                <!-- /Logo -->
                <a id="mobile_btn" class="mobile_btn" href="#sidebar">
                    <span class="bar-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </a>

                <!-- Header Menu -->
                <ul class="nav user-menu">

                    <!-- Search -->
                    <li class="nav-item nav-searchinputs">
                        <div class="top-nav-search">
                            <a href="javascript:void(0);" class="responsive-search">
                                <i class="fa fa-search"></i>
                            </a>
                         
                        </div>
                    </li>
                    <!-- /Search -->




                    <li class="nav-item pos-nav">
                        <a href="{{ route('Pos.list') }}" class="btn btn-dark btn-md d-inline-flex align-items-center">
                            <i class="ti ti-device-laptop me-1"></i>POS
                        </a>
                    </li>

                    <!-- Flag -->
                    <li class="nav-item dropdown has-arrow flag-nav nav-item-box">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="javascript:void(0);"
                            role="button">
                            <img src="{{ asset('assets/img/flags/us-flag.svg') }}" alt="Language" class="img-fluid">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a href="javascript:void(0);" class="dropdown-item">
                                <img src="assets/img/flags/english.svg" alt="Img" height="16">English
                            </a>
                            <a href="javascript:void(0);" class="dropdown-item">
                                <img src="assets/img/flags/arabic.svg" alt="Img" height="16">Arabic
                            </a>
                        </div>
                    </li>
                    <!-- /Flag -->


                    <!-- /Notifications -->

                  
                    <li class="nav-item dropdown has-arrow main-drop profile-nav">
                        <a href="javascript:void(0);" class="nav-link userset" data-bs-toggle="dropdown">
                            <span class="user-info p-0">
                                <span class="user-letter">
                                    <img src="{{ asset('assets/img/profiles/avator1.jpg') }}" alt="Img"
                                        class="img-fluid">
                                </span>
                            </span>
                        </a>
                        <div class="dropdown-menu menu-drop-user">
                            <div class="profileset d-flex align-items-center">
                                <span class="user-img me-2">
                                    <img src="{{ asset('assets/img/profiles/avator1.jpg') }}" alt="Img">
                                </span>
                                <div>
                                   <h6 class="fw-medium">{{ Auth::user()->name }}</h6>
                                    
                                </div>
                            </div>
                            <a class="dropdown-item" href="#"><i
                                    class="ti ti-user-circle me-2"></i>MyProfile</a>
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item logout pb-0">
                                    <i class="ti ti-logout me-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
                <!-- /Header Menu -->

               

                <!-- /Mobile Menu -->
            </div>
        </div>
        <!-- /Header -->

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <!-- Logo -->
            <div class="sidebar-logo active">
                <a href="{{ route('dashboard') }}" class="logo logo-normal">
                    <img src="{{ asset('assets/img/logo.jpg') }}" alt="Img">

                </a>
                <a href="index.html" class="logo logo-white">
                    <img src="assets/img/logo-white.jpg" alt="Img">
                </a>
                <a href="index.html" class="logo-small">
                    <img src="assets/img/logo-small.jpg" alt="Img">
                </a>
                <a id="toggle_btn" href="javascript:void(0);">
                    <i data-feather="chevrons-left" class="feather-16"></i>
                </a>
            </div>
            <!-- /Logo -->
            <div class="modern-profile p-3 pb-0">
                <div class="text-center rounded bg-light p-3 mb-4 user-profile">
                    <div class="avatar avatar-lg online mb-3">
                        <img src="assets/img/customer/customer15.jpg" alt="Img"
                            class="img-fluid rounded-circle">
                    </div>
                    <h6 class="fs-14 fw-bold mb-1">Adrian Herman</h6>
                    <p class="fs-12 mb-0">System Admin</p>
                </div>
                <div class="sidebar-nav mb-3">
                    <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent"
                        role="tablist">
                        <li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
                        <li class="nav-item"><a class="nav-link border-0" href="chat.html">Chats</a></li>
                        <li class="nav-item"><a class="nav-link border-0" href="email.html">Inbox</a></li>
                    </ul>
                </div>
            </div>
            <div class="sidebar-header p-3 pb-0 pt-2">
                <div class="text-center rounded bg-light p-2 mb-4 sidebar-profile d-flex align-items-center">
                    <div class="avatar avatar-md onlin">
                        <img src="assets/img/customer/customer15.jpg" alt="Img"
                            class="img-fluid rounded-circle">
                    </div>
                    <div class="text-start sidebar-profile-info ms-2">
                        <h6 class="fs-14 fw-bold mb-1">Adrian Herman</h6>
                        <p class="fs-12">System Admin</p>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between menu-item mb-3">
                    <div>
                        <a href="index.html" class="btn btn-sm btn-icon bg-light">
                            <i class="ti ti-layout-grid-remove"></i>
                        </a>
                    </div>
                    <div>
                        <a href="chat.html" class="btn btn-sm btn-icon bg-light">
                            <i class="ti ti-brand-hipchat"></i>
                        </a>
                    </div>
                    <div>
                        <a href="email.html" class="btn btn-sm btn-icon bg-light position-relative">
                            <i class="ti ti-message"></i>
                        </a>
                    </div>
                    <div class="notification-item">
                        <a href="activities.html" class="btn btn-sm btn-icon bg-light position-relative">
                            <i class="ti ti-bell"></i>
                            <span class="notification-status-dot"></span>
                        </a>
                    </div>
                    <div class="me-0">
                        <a href="general-settings.html" class="btn btn-sm btn-icon bg-light">
                            <i class="ti ti-settings"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                   @php
    $isAdmin = auth()->check() && (int)auth()->user()->role === 1;
    $isUser  = auth()->check() && (int)auth()->user()->role === 2;
@endphp

<ul>
    {{-- ######## MAIN ######## --}}
    <li class="submenu-open">
        <h6 class="submenu-hdr">Main</h6>
        <ul>
            <li class="submenu">
                <a href="javascript:void(0);" class="subdrop {{ request()->routeIs('dashboard','user.dashboard') ? 'active' : '' }}">
                    <i class="ti ti-layout-grid fs-16 me-2"></i>
                    <span>Dashboard</span>
                    <span class="menu-arrow"></span>
                </a>
                <ul>
                    @if($isAdmin)
                        <li>
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                Dashboard
                            </a>
                        </li>
                    @endif
                    @if($isUser)
                        <li>
                            <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                                My Dashboard
                            </a>
                        </li>
                    @endif
                </ul>
            </li>
        </ul>
    </li>

    {{-- ######## ADMIN-ONLY ######## --}}
    @if($isAdmin)
    <li class="submenu-open">
        <h6 class="submenu-hdr">Inventory</h6>
        <ul>
            <li>
                <a href="{{ route('product.list') }}" class="{{ request()->routeIs('product.list') ? 'active' : '' }}">
                    <i data-feather="box"></i><span>Products</span>
                </a>
            </li>
            <li>
                <a href="{{ route('product.add') }}" class="{{ request()->routeIs('product.add') ? 'active' : '' }}">
                    <i data-feather="box"></i><span>Create Products</span>
                </a>
            </li>
            <li>
                <a href="{{ route('Stock.list') }}" class="{{ request()->routeIs('Stock.list') ? 'active' : '' }}">
                    <i class="ti ti-trending-up-2 fs-16 me-2"></i><span>Low Stocks</span>
                </a>
            </li>
            <li>
                <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.index') ? 'active' : '' }}">
                    <i class="ti ti-list-details fs-16 me-2"></i><span>Category</span>
                </a>
            </li>
            <li>
                <a href="{{ route('sub-category.list') }}" class="{{ request()->routeIs('sub-category.list') ? 'active' : '' }}">
                    <i class="ti ti-carousel-vertical fs-16 me-2"></i><span>Sub Category</span>
                </a>
            </li>
            <li>
                <a href="{{ route('brand.list') }}" class="{{ request()->routeIs('brand.list') ? 'active' : '' }}">
                    <i class="ti ti-triangles fs-16 me-2"></i><span>Brands</span>
                </a>
            </li>
            <li>
                <a href="{{ route('units.list') }}" class="{{ request()->routeIs('units.list') ? 'active' : '' }}">
                    <i class="ti ti-brand-unity fs-16 me-2"></i><span>Units</span>
                </a>
            </li>
            <li>
                <a href="{{ route('variant.list') }}" class="{{ request()->routeIs('variant.list') ? 'active' : '' }}">
                    <i class="ti ti-checklist fs-16 me-2"></i><span>Variant Attributes</span>
                </a>
            </li>
            <li>
                <a href="{{ route('PrintBarcode.list') }}" class="{{ request()->routeIs('PrintBarcode.list') ? 'active' : '' }}">
                    <i class="ti ti-barcode fs-16 me-2"></i><span>Print Barcode</span>
                </a>
            </li>
        </ul>
    </li>

    <li class="submenu-open">
        <h6 class="submenu-hdr">Sales</h6>
        <ul>
            <li class="submenu">
                <a href="javascript:void(0);">
                    <i class="ti ti-layout-grid fs-16 me-2"></i><span>Sales</span><span class="menu-arrow"></span>
                </a>
                <ul>
                    <li><a href="{{ route('Sales.list') }}" class="{{ request()->routeIs('Sales.list') ? 'active' : '' }}">Orders</a></li>
                </ul>
            </li>
            <li>
                <a href="{{ route('Invoice.add') }}" class="{{ request()->routeIs('Invoice.add') ? 'active' : '' }}">
                    <i class="ti ti-file-invoice fs-16 me-2"></i><span>Create Invoices</span>
                </a>
            </li>
            <li>
                <a href="{{ route('Invoice.list') }}" class="{{ request()->routeIs('Invoice.list') ? 'active' : '' }}">
                    <i class="ti ti-receipt-refund fs-16 me-2"></i><span>Invoices List</span>
                </a>
            </li>
            <li>
                <a href="{{ route('Pos.list') }}" class="{{ request()->routeIs('Pos.list') ? 'active' : '' }}">
                    <i class="ti ti-receipt-refund fs-16 me-2"></i><span>POS</span>
                </a>
            </li>
        </ul>
    </li>

    <li class="submenu-open">
        <h6 class="submenu-hdr">Payment</h6>
        <ul>
            <li>
                <a href="{{ route('payment.history') }}" class="{{ request()->routeIs('payment.history') ? 'active' : '' }}">
                    <i class="ti ti-shopping-bag fs-16 me-2"></i><span>Payment History</span>
                </a>
            </li>
        </ul>
    </li>

    <li class="submenu-open">
        <h6 class="submenu-hdr">Peoples</h6>
        <ul>
            <li>
                <a href="{{ route('Customer.list') }}" class="{{ request()->routeIs('Customer.list') ? 'active' : '' }}">
                    <i class="ti ti-users-group fs-16 me-2"></i><span>Customers</span>
                </a>
            </li>
            <li>
                <a href="{{ route('warehouses.list') }}" class="{{ request()->routeIs('warehouses.list') ? 'active' : '' }}">
                    <i class="ti ti-archive fs-16 me-2"></i><span>Warehouses</span>
                </a>
            </li>
        </ul>
    </li>
    @endif
    {{-- /ADMIN-ONLY --}}

    {{-- ######## USER-ONLY ######## --}}
    @if($isUser)
    <li class="submenu-open">
        <h6 class="submenu-hdr">My Account</h6>
        <ul>
            <li>
                <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <i class="ti ti-layout-grid fs-16 me-2"></i><span>My Dashboard</span>
                </a>
            </li>
            @if(Route::has('invoice.user.list'))
            <li>
                <a href="{{ route('invoice.user.list') }}" class="{{ request()->routeIs('invoice.user.list') ? 'active' : '' }}">
                    <i class="ti ti-file-invoice fs-16 me-2"></i><span>My Invoices</span>
                </a>
            </li>
            @endif
            @if(Route::has('payment.history'))
            <li>
                <a href="{{ route('payment.history') }}" class="{{ request()->routeIs('payment.history') ? 'active' : '' }}">
                    <i class="ti ti-shopping-bag fs-16 me-2"></i><span>Payment History</span>
                </a>
            </li>
            @endif
            @if(Route::has('profile.edit'))
            <li>
                <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                    <i class="ti ti-user-circle fs-16 me-2"></i><span>My Profile</span>
                </a>
            </li>
            @endif
        </ul>
    </li>
    @endif
    {{-- /USER-ONLY --}}

    {{-- ######## SETTINGS (shared) ######## --}}
    
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item logout pb-0">
                        <i class="ti ti-logout me-2"></i>Logout
                    </button>
                </form>
            </li>
        </ul>
    </li>
</ul>

                </div>
            </div>
        </div>
        <!-- /Sidebar -->

        <!-- Horizontal Sidebar -->
     
        
        <!-- /Horizontal Sidebar -->

        <!-- Two Col Sidebar -->
       
        <!-- /Two Col Sidebar -->

        <div class="page-wrapper">
            <div class="content">
                @yield('content')
            </div>
        </div>

        <!-- /Add Stock -->
        <!-- jQuery -->
        <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>

        <!-- Feather Icon JS -->
        <script src="{{ asset('assets/js/feather.min.js') }}"></script>

        <!-- Slimscroll JS -->
        <script src="{{ asset('assets/js/jquery.slimscroll.min.js') }}"></script>

        <!-- Bootstrap Core JS -->
        <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

        <!-- ApexChart JS -->
        <script src="{{ asset('assets/plugins/apexchart/apexcharts.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/apexchart/chart-data.js') }}"></script>

        <!-- Chart JS -->
        <script src="{{ asset('assets/plugins/chartjs/chart.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/chartjs/chart-data.js') }}"></script>

        <!-- Daterangepicker JS -->
        <script src="{{ asset('assets/js/moment.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/daterangepicker/daterangepicker.js') }}"></script>

        <!-- Select2 JS -->
        <script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>

        <!-- Color Picker JS -->
        <script src="{{ asset('assets/plugins/@simonwep/pickr/pickr.es5.min.js') }}"></script>

        <!-- Custom JS -->
        <script src="{{ asset('assets/js/theme-colorpicker.js') }}"></script>
        <script src="{{ asset('assets/js/script.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



        @stack('scripts')



</body>


</html>
