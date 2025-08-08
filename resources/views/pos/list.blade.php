<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from dreamspos.dreamstechnologies.com/html/template/pos.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 04 Jul 2025 14:25:24 GMT -->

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
    <title>Dreams POS - Inventory Management & Admin Dashboard Template</title>

    <script src="assets/js/theme-script.js" type="7dd60d2a66b33cb43cdc3ed8-text/javascript"></script>

    <!-- Favicon -->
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
    <style>
        .category-list .nav-link {
            font-weight: 500;
            color: #333;
            background: #f8f9fa;
            border-radius: 0.375rem;
            padding: 10px 15px;
            transition: all 0.2s ease-in-out;
            text-align: left;
        }

        .category-list .nav-link:hover {
            background-color: #e2e6ea;
            color: #000;
        }

        .category-list .nav-link.active {
            background-color: #007bff;
            color: #fff;
            font-weight: 600;
        }
    </style>
</head>

<body class="pos-page">
    {{-- <div id="global-loader" >
			<div class="whirly-loader"> </div>
		</div> --}}
    <!-- Main Wrapper -->
    <div class="main-wrapper pos-five">

        <!-- Header -->
        <div class="header pos-header">

            <!-- Logo -->
            <div class="header-left active">
                <a href="index.html" class="logo logo-normal">
                    <img src="{{ asset('assets/img/logo.jpg') }}" alt="Img">
                </a>
                <a href="index.html" class="logo logo-white">
                    <img src="{{ asset('assets/img/logo.jpg') }}" alt="Img">
                </a>
                <a href="index.html" class="logo-small">
                    <img src="{{ asset('assets/img/logo.jpg') }}" alt="Img">
                </a>
            </div>
            <!-- /Logo -->

            <a id="mobile_btn" class="mobile_btn d-none" href="#sidebar">
                <span class="bar-icon">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </a>

            <!-- Header Menu -->
            <ul class="nav user-menu">

                <!-- Search -->
                <li class="nav-item time-nav">
                    <span class="bg-teal text-white d-inline-flex align-items-center">
                        <img src="{{ asset('assets/img/icons/clock-icon.svg') }}" alt="img" class="me-2">
                        <span id="live-clock">--:--:--</span>
                    </span>
                </li>
                <!-- /Search -->

                <li class="nav-item pos-nav">
                    <a href="{{ route('dashboard') }}" class="btn btn-purple btn-md d-inline-flex align-items-center">
                        <i class="ti ti-world me-1"></i>Dashboard
                    </a>
                </li>

                <!-- Select Store -->
               
            </ul>
            <!-- /Header Menu -->

            <!-- Mobile Menu -->
            <div class="dropdown mobile-user-menu">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                    aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="profile.html">My Profile</a>
                    <a class="dropdown-item" href="general-settings.html">Settings</a>
                    <a class="dropdown-item" href="signin.html">Logout</a>
                </div>
            </div>
            <!-- /Mobile Menu -->
        </div>
        <!-- Header -->

        <!-- Sidebar -->
        <div class="sidebar d-none" id="sidebar">
            <!-- Logo -->
            <div class="sidebar-logo">
                <a href="index.html" class="logo logo-normal">
                    <img src="assets/img/logo.svg" alt="Img">
                </a>
                <a href="index.html" class="logo logo-white">
                    <img src="assets/img/logo-white.svg" alt="Img">
                </a>
                <a href="index.html" class="logo-small">
                    <img src="assets/img/logo-small.png" alt="Img">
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
                    <ul>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Main</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="subdrop active"><i
                                            class="ti ti-layout-grid fs-16 me-2"></i><span>Dashboard</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="index.html" class="active">Admin Dashboard</a></li>
                                        <li><a href="admin-dashboard.html">Admin Dashboard 2</a></li>
                                        <li><a href="sales-dashboard.html">Sales Dashboard</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-user-edit fs-16 me-2"></i><span>Super Admin</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="dashboard.html">Dashboard</a></li>
                                        <li><a href="companies.html">Companies</a></li>
                                        <li><a href="subscription.html">Subscriptions</a></li>
                                        <li><a href="packages.html">Packages</a></li>
                                        <li><a href="domain.html">Domain</a></li>
                                        <li><a href="purchase-transaction.html">Purchase Transaction</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-brand-apple-arcade fs-16 me-2"></i><span>Application</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="chat.html">Chat</a></li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Call<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="video-call.html">Video Call</a></li>
                                                <li><a href="audio-call.html">Audio Call</a></li>
                                                <li><a href="call-history.html">Call History</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="calendar.html">Calendar</a></li>
                                        <li><a href="contacts.html">Contacts</a></li>
                                        <li><a href="email.html">Email</a></li>
                                        <li><a href="todo.html">To Do</a></li>
                                        <li><a href="notes.html">Notes</a></li>
                                        <li><a href="file-manager.html">File Manager</a></li>
                                        <li><a href="projects.html">Projects</a></li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Ecommerce<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="products.html">Products</a></li>
                                                <li><a href="orders.html">Orders</a></li>
                                                <li><a href="customers.html">Customers</a></li>
                                                <li><a href="cart.html">Cart</a></li>
                                                <li><a href="checkout.html">Checkout</a></li>
                                                <li><a href="wishlist.html">Wishlist</a></li>
                                                <li><a href="reviews.html">Reviews</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="social-feed.html">Social Feed</a></li>
                                        <li><a href="search-list.html">Search List</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-layout-sidebar-right-collapse fs-16 me-2"></i><span>Layouts</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="layout-horizontal.html">Horizontal</a></li>
                                        <li><a href="layout-detached.html">Detached</a></li>
                                        <li><a href="layout-two-column.html">Two Column</a></li>
                                        <li><a href="layout-hovered.html">Hovered</a></li>
                                        <li><a href="layout-boxed.html">Boxed</a></li>
                                        <li><a href="layout-rtl.html">RTL</a></li>
                                        <li><a href="layout-dark.html">Dark</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Inventory</h6>
                            <ul>
                                <li><a href="product-list.html"><i data-feather="box"></i><span>Products</span></a>
                                </li>
                                <li><a href="add-product.html"><i class="ti ti-table-plus fs-16 me-2"></i><span>Create
                                            Product</span></a></li>
                                <li><a href="expired-products.html"><i
                                            class="ti ti-progress-alert fs-16 me-2"></i><span>Expired
                                            Products</span></a></li>
                                <li><a href="low-stocks.html"><i class="ti ti-trending-up-2 fs-16 me-2"></i><span>Low
                                            Stocks</span></a></li>
                                <li><a href="category-list.html"><i
                                            class="ti ti-list-details fs-16 me-2"></i><span>Category</span></a></li>
                                <li><a href="sub-categories.html"><i
                                            class="ti ti-carousel-vertical fs-16 me-2"></i><span>Sub
                                            Category</span></a></li>
                                <li><a href="brand-list.html"><i
                                            class="ti ti-triangles fs-16 me-2"></i><span>Brands</span></a></li>
                                <li><a href="units.html"><i
                                            class="ti ti-brand-unity fs-16 me-2"></i><span>Units</span></a></li>
                                <li><a href="varriant-attributes.html"><i
                                            class="ti ti-checklist fs-16 me-2"></i><span>Variant Attributes</span></a>
                                </li>
                                <li><a href="warranty.html"><i
                                            class="ti ti-certificate fs-16 me-2"></i><span>Warranties</span></a></li>
                                <li><a href="barcode.html"><i class="ti ti-barcode fs-16 me-2"></i><span>Print
                                            Barcode</span></a></li>
                                <li><a href="qrcode.html"><i class="ti ti-qrcode fs-16 me-2"></i><span>Print QR
                                            Code</span></a></li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Stock</h6>
                            <ul>
                                <li><a href="manage-stocks.html"><i class="ti ti-stack-3 fs-16 me-2"></i><span>Manage
                                            Stock</span></a></li>
                                <li><a href="stock-adjustment.html"><i
                                            class="ti ti-stairs-up fs-16 me-2"></i><span>Stock Adjustment</span></a>
                                </li>
                                <li><a href="stock-transfer.html"><i
                                            class="ti ti-stack-pop fs-16 me-2"></i><span>Stock Transfer</span></a></li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Sales</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-layout-grid fs-16 me-2"></i><span>Sales</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="online-orders.html">Online Orders</a></li>
                                        <li><a href="pos-orders.html">POS Orders</a></li>
                                    </ul>
                                </li>
                                <li><a href="invoice.html"><i
                                            class="ti ti-file-invoice fs-16 me-2"></i><span>Invoices</span></a></li>
                                <li><a href="sales-returns.html"><i
                                            class="ti ti-receipt-refund fs-16 me-2"></i><span>Sales Return</span></a>
                                </li>
                                <li><a href="quotation-list.html"><i
                                            class="ti ti-files fs-16 me-2"></i><span>Quotation</span></a></li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-device-laptop fs-16 me-2"></i><span>POS</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="pos.html">POS 1</a></li>
                                        <li><a href="pos-2.html">POS 2</a></li>
                                        <li><a href="pos-3.html">POS 3</a></li>
                                        <li><a href="pos-4.html">POS 4</a></li>
                                        <li><a href="pos-5.html">POS 5</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Promo</h6>
                            <ul>
                                <li><a href="coupons.html"><i
                                            class="ti ti-ticket fs-16 me-2"></i><span>Coupons</span></a></li>
                                <li><a href="gift-cards.html"><i class="ti ti-cards fs-16 me-2"></i><span>Gift
                                            Cards</span></a></li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-file-percent fs-16 me-2"></i><span>Discount</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="discount-plan.html">Discount Plan</a></li>
                                        <li><a href="discount.html">Discount</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Purchases</h6>
                            <ul>
                                <li><a href="purchase-list.html"><i
                                            class="ti ti-shopping-bag fs-16 me-2"></i><span>Purchases</span></a></li>
                                <li><a href="purchase-order-report.html"><i
                                            class="ti ti-file-unknown fs-16 me-2"></i><span>Purchase Order</span></a>
                                </li>
                                <li><a href="purchase-returns.html"><i
                                            class="ti ti-file-upload fs-16 me-2"></i><span>Purchase Return</span></a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Finance & Accounts</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-file-stack fs-16 me-2"></i><span>Expenses</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="expense-list.html">Expenses</a></li>
                                        <li><a href="expense-category.html">Expense Category</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-file-pencil fs-16 me-2"></i><span>Income</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="income.html">Income</a></li>
                                        <li><a href="income-category.html">Income Category</a></li>
                                    </ul>
                                </li>
                                <li><a href="account-list.html"><i
                                            class="ti ti-building-bank fs-16 me-2"></i><span>Bank Accounts</span></a>
                                </li>
                                <li><a href="money-transfer.html"><i class="ti ti-moneybag fs-16 me-2"></i><span>Money
                                            Transfer</span></a></li>
                                <li><a href="balance-sheet.html"><i
                                            class="ti ti-report-money fs-16 me-2"></i><span>Balance Sheet</span></a>
                                </li>
                                <li><a href="trial-balance.html"><i
                                            class="ti ti-alert-circle fs-16 me-2"></i><span>Trial Balance</span></a>
                                </li>
                                <li><a href="cash-flow.html"><i class="ti ti-zoom-money fs-16 me-2"></i><span>Cash
                                            Flow</span></a></li>
                                <li><a href="account-statement.html"><i
                                            class="ti ti-file-infinity fs-16 me-2"></i><span>Account
                                            Statement</span></a></li>

                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Peoples</h6>
                            <ul>
                                <li><a href="customers.html"><i
                                            class="ti ti-users-group fs-16 me-2"></i><span>Customers</span></a></li>
                                <li><a href="billers.html"><i
                                            class="ti ti-user-up fs-16 me-2"></i><span>Billers</span></a></li>
                                <li><a href="suppliers.html"><i
                                            class="ti ti-user-dollar fs-16 me-2"></i><span>Suppliers</span></a></li>
                                <li><a href="store-list.html"><i
                                            class="ti ti-home-bolt fs-16 me-2"></i><span>Stores</span></a></li>
                                <li><a href="warehouse.html"><i
                                            class="ti ti-archive fs-16 me-2"></i><span>Warehouses</span></a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">HRM</h6>
                            <ul>
                                <li><a href="employees-grid.html"><i
                                            class="ti ti-user fs-16 me-2"></i><span>Employees</span></a></li>
                                <li><a href="department-grid.html"><i
                                            class="ti ti-compass fs-16 me-2"></i><span>Departments</span></a></li>
                                <li><a href="designation.html"><i
                                            class="ti ti-git-merge fs-16 me-2"></i><span>Designation</span></a></li>
                                <li><a href="shift.html"><i
                                            class="ti ti-arrows-shuffle fs-16 me-2"></i><span>Shifts</span></a></li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-user-cog fs-16 me-2"></i><span>Attendence</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="attendance-employee.html">Employee</a></li>
                                        <li><a href="attendance-admin.html">Admin</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-calendar fs-16 me-2"></i><span>Leaves</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="leaves-admin.html">Admin Leaves</a></li>
                                        <li><a href="leaves-employee.html">Employee Leaves</a></li>
                                        <li><a href="leave-types.html">Leave Types</a></li>
                                    </ul>
                                </li>
                                <li><a href="holidays.html"><i
                                            class="ti ti-calendar-share fs-16 me-2"></i><span>Holidays</span></a>
                                </li>
                                <li class="submenu">
                                    <a href="employee-salary.html"><i
                                            class="ti ti-file-dollar fs-16 me-2"></i><span>Payroll</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="employee-salary.html">Employee Salary</a></li>
                                        <li><a href="payslip.html">Payslip</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Reports</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-chart-bar fs-16 me-2"></i><span>Sales Report</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="sales-report.html">Sales Report</a></li>
                                        <li><a href="best-seller.html">Best Seller</a></li>
                                    </ul>
                                </li>
                                <li><a href="purchase-report.html"><i
                                            class="ti ti-chart-pie-2 fs-16 me-2"></i><span>Purchase report</span></a>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-triangle-inverted fs-16 me-2"></i><span>Inventory
                                            Report</span><span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="inventory-report.html">Inventory Report</a></li>
                                        <li><a href="stock-history.html">Stock History</a></li>
                                        <li><a href="sold-stock.html">Sold Stock</a></li>
                                    </ul>
                                </li>
                                <li><a href="invoice-report.html"><i
                                            class="ti ti-businessplan fs-16 me-2"></i><span>Invoice Report</span></a>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-user-star fs-16 me-2"></i><span>Supplier Report</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="supplier-report.html">Supplier Report</a></li>
                                        <li><a href="supplier-due-report.html">Supplier Due Report</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-report fs-16 me-2"></i><span>Customer Report</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="customer-report.html">Customer Report</a></li>
                                        <li><a href="customer-due-report.html">Customer Due Report</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-report-analytics fs-16 me-2"></i><span>Product
                                            Report</span><span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="product-report.html">Product Report</a></li>
                                        <li><a href="product-expiry-report.html">Product Expiry Report</a></li>
                                        <li><a href="product-quantity-alert.html">Product Quantity Alert</a></li>
                                    </ul>
                                </li>
                                <li><a href="expense-report.html"><i
                                            class="ti ti-file-vector fs-16 me-2"></i><span>Expense Report</span></a>
                                </li>
                                <li><a href="income-report.html"><i
                                            class="ti ti-chart-ppf fs-16 me-2"></i><span>Income Report</span></a></li>
                                <li><a href="tax-reports.html"><i class="ti ti-chart-dots-2 fs-16 me-2"></i><span>Tax
                                            Report</span></a></li>
                                <li><a href="profit-and-loss.html"><i
                                            class="ti ti-chart-donut fs-16 me-2"></i><span>Profit & Loss</span></a>
                                </li>
                                <li><a href="annual-report.html"><i
                                            class="ti ti-report-search fs-16 me-2"></i><span>Annual Report</span></a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Content (CMS)</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-page-break fs-16 me-2"></i><span>Pages</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="pages.html">Pages</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-wallpaper fs-16 me-2"></i><span>Blog</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="all-blog.html">All Blog</a></li>
                                        <li><a href="blog-tag.html">Blog Tags</a></li>
                                        <li><a href="blog-categories.html">Categories</a></li>
                                        <li><a href="blog-comments.html">Blog Comments</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-map-pin fs-16 me-2"></i><span>Location</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="countries.html">Countries</a></li>
                                        <li><a href="states.html">States</a></li>
                                        <li><a href="cities.html">Cities</a></li>
                                    </ul>
                                </li>
                                <li><a href="testimonials.html"><i
                                            class="ti ti-star fs-16 me-2"></i><span>Testimonials</span></a></li>
                                <li><a href="faq.html"><i
                                            class="ti ti-help-circle fs-16 me-2"></i><span>FAQ</span></a></li>

                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">User Management</h6>
                            <ul>
                                <li><a href="users.html"><i
                                            class="ti ti-shield-up fs-16 me-2"></i><span>Users</span></a></li>
                                <li><a href="roles-permissions.html"><i
                                            class="ti ti-jump-rope fs-16 me-2"></i><span>Roles & Permissions</span></a>
                                </li>
                                <li><a href="delete-account.html"><i class="ti ti-trash-x fs-16 me-2"></i><span>Delete
                                            Account Request</span></a></li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Pages</h6>
                            <ul>
                                <li><a href="profile.html"><i
                                            class="ti ti-user-circle fs-16 me-2"></i><span>Profile</span></a></li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-shield fs-16 me-2"></i><span>Authentication</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Login<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="signin.html">Cover</a></li>
                                                <li><a href="signin-2.html">Illustration</a></li>
                                                <li><a href="signin-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Register<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="register.html">Cover</a></li>
                                                <li><a href="register-2.html">Illustration</a></li>
                                                <li><a href="register-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Forgot
                                                Password<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="forgot-password.html">Cover</a></li>
                                                <li><a href="forgot-password-2.html">Illustration</a></li>
                                                <li><a href="forgot-password-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Reset
                                                Password<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="reset-password.html">Cover</a></li>
                                                <li><a href="reset-password-2.html">Illustration</a></li>
                                                <li><a href="reset-password-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Email
                                                Verification<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="email-verification.html">Cover</a></li>
                                                <li><a href="email-verification-2.html">Illustration</a></li>
                                                <li><a href="email-verification-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">2 Step
                                                Verification<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="two-step-verification.html">Cover</a></li>
                                                <li><a href="two-step-verification-2.html">Illustration</a></li>
                                                <li><a href="two-step-verification-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="lock-screen.html">Lock Screen</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-file-x fs-16 me-2"></i><span>Error
                                            Pages</span><span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="error-404.html">404 Error </a></li>
                                        <li><a href="error-500.html">500 Error </a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="blank-page.html"><i class="ti ti-file fs-16 me-2"></i><span>Blank
                                            Page</span> </a>
                                </li>
                                <li>
                                    <a href="pricing.html"><i
                                            class="ti ti-currency-dollar fs-16 me-2"></i><span>Pricing</span> </a>
                                </li>
                                <li>
                                    <a href="coming-soon.html"><i class="ti ti-send fs-16 me-2"></i><span>Coming
                                            Soon</span> </a>
                                </li>
                                <li>
                                    <a href="under-maintenance.html"><i
                                            class="ti ti-alert-triangle fs-16 me-2"></i><span>Under Maintenance</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Settings</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-settings fs-16 me-2"></i><span>General Settings</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="general-settings.html">Profile</a></li>
                                        <li><a href="security-settings.html">Security</a></li>
                                        <li><a href="notification.html">Notifications</a></li>
                                        <li><a href="connected-apps.html">Connected Apps</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-world fs-16 me-2"></i><span>Website
                                            Settings</span><span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="system-settings.html">System Settings</a></li>
                                        <li><a href="company-settings.html">Company Settings </a></li>
                                        <li><a href="localization-settings.html">Localization</a></li>
                                        <li><a href="prefixes.html">Prefixes</a></li>
                                        <li><a href="preference.html">Preference</a></li>
                                        <li><a href="appearance.html">Appearance</a></li>
                                        <li><a href="social-authentication.html">Social Authentication</a></li>
                                        <li><a href="language-settings.html">Language</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-device-mobile fs-16 me-2"></i>
                                        <span>App Settings</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Invoice<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="invoice-settings.html">Invoice Settings</a></li>
                                                <li><a href="invoice-template.html">Invoice Template</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="printer-settings.html">Printer</a></li>
                                        <li><a href="pos-settings.html">POS</a></li>
                                        <li><a href="custom-fields.html">Custom Fields</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-device-desktop fs-16 me-2"></i>
                                        <span>System Settings</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Email<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="email-settings.html">Email Settings</a></li>
                                                <li><a href="email-template.html">Email Template</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">SMS<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="sms-settings.html">SMS Settings</a></li>
                                                <li><a href="sms-template.html">SMS Template</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="otp-settings.html">OTP</a></li>
                                        <li><a href="gdpr-settings.html">GDPR Cookies</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-settings-dollar fs-16 me-2"></i>
                                        <span>Financial Settings</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="payment-gateway-settings.html">Payment Gateway</a></li>
                                        <li><a href="bank-settings-grid.html">Bank Accounts</a></li>
                                        <li><a href="tax-rates.html">Tax Rates</a></li>
                                        <li><a href="currency-settings.html">Currencies</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-settings-2 fs-16 me-2"></i>
                                        <span>Other Settings</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="storage-settings.html">Storage</a></li>
                                        <li><a href="ban-ip-address.html">Ban IP Address</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="signin.html"><i class="ti ti-logout fs-16 me-2"></i><span>Logout</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">UI Interface</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-vector-bezier fs-16 me-2"></i><span>Base UI</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="ui-alerts.html">Alerts</a></li>
                                        <li><a href="ui-accordion.html">Accordion</a></li>
                                        <li><a href="ui-avatar.html">Avatar</a></li>
                                        <li><a href="ui-badges.html">Badges</a></li>
                                        <li><a href="ui-borders.html">Border</a></li>
                                        <li><a href="ui-buttons.html">Buttons</a></li>
                                        <li><a href="ui-buttons-group.html">Button Group</a></li>
                                        <li><a href="ui-breadcrumb.html">Breadcrumb</a></li>
                                        <li><a href="ui-cards.html">Card</a></li>
                                        <li><a href="ui-carousel.html">Carousel</a></li>
                                        <li><a href="ui-colors.html">Colors</a></li>
                                        <li><a href="ui-dropdowns.html">Dropdowns</a></li>
                                        <li><a href="ui-grid.html">Grid</a></li>
                                        <li><a href="ui-images.html">Images</a></li>
                                        <li><a href="ui-lightbox.html">Lightbox</a></li>
                                        <li><a href="ui-media.html">Media</a></li>
                                        <li><a href="ui-modals.html">Modals</a></li>
                                        <li><a href="ui-offcanvas.html">Offcanvas</a></li>
                                        <li><a href="ui-pagination.html">Pagination</a></li>
                                        <li><a href="ui-popovers.html">Popovers</a></li>
                                        <li><a href="ui-progress.html">Progress</a></li>
                                        <li><a href="ui-placeholders.html">Placeholders</a></li>
                                        <li><a href="ui-rangeslider.html">Range Slider</a></li>
                                        <li><a href="ui-spinner.html">Spinner</a></li>
                                        <li><a href="ui-sweetalerts.html">Sweet Alerts</a></li>
                                        <li><a href="ui-nav-tabs.html">Tabs</a></li>
                                        <li><a href="ui-toasts.html">Toasts</a></li>
                                        <li><a href="ui-tooltips.html">Tooltips</a></li>
                                        <li><a href="ui-typography.html">Typography</a></li>
                                        <li><a href="ui-video.html">Video</a></li>
                                        <li><a href="ui-sortable.html">Sortable</a></li>
                                        <li><a href="ui-swiperjs.html">Swiperjs</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i data-feather="layers"></i><span>Advanced UI</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="ui-ribbon.html">Ribbon</a></li>
                                        <li><a href="ui-clipboard.html">Clipboard</a></li>
                                        <li><a href="ui-drag-drop.html">Drag & Drop</a></li>
                                        <li><a href="ui-rangeslider.html">Range Slider</a></li>
                                        <li><a href="ui-rating.html">Rating</a></li>
                                        <li><a href="ui-text-editor.html">Text Editor</a></li>
                                        <li><a href="ui-counter.html">Counter</a></li>
                                        <li><a href="ui-scrollbar.html">Scrollbar</a></li>
                                        <li><a href="ui-stickynote.html">Sticky Note</a></li>
                                        <li><a href="ui-timeline.html">Timeline</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-chart-infographic fs-16 me-2"></i>
                                        <span>Charts</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="chart-apex.html">Apex Charts</a></li>
                                        <li><a href="chart-c3.html">Chart C3</a></li>
                                        <li><a href="chart-js.html">Chart Js</a></li>
                                        <li><a href="chart-morris.html">Morris Charts</a></li>
                                        <li><a href="chart-flot.html">Flot Charts</a></li>
                                        <li><a href="chart-peity.html">Peity Charts</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-icons fs-16 me-2"></i>
                                        <span>Icons</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="icon-fontawesome.html">Fontawesome Icons</a></li>
                                        <li><a href="icon-feather.html">Feather Icons</a></li>
                                        <li><a href="icon-ionic.html">Ionic Icons</a></li>
                                        <li><a href="icon-material.html">Material Icons</a></li>
                                        <li><a href="icon-pe7.html">Pe7 Icons</a></li>
                                        <li><a href="icon-simpleline.html">Simpleline Icons</a></li>
                                        <li><a href="icon-themify.html">Themify Icons</a></li>
                                        <li><a href="icon-weather.html">Weather Icons</a></li>
                                        <li><a href="icon-typicon.html">Typicon Icons</a></li>
                                        <li><a href="icon-flag.html">Flag Icons</a></li>
                                        <li><a href="icon-tabler.html">Tabler Icons</a></li>
                                        <li><a href="icon-bootstrap.html">Bootstrap Icons</a></li>
                                        <li><a href="icon-remix.html">Remix Icons</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-input-search fs-16 me-2"></i><span>Forms</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">Form Elements<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="form-basic-inputs.html">Basic Inputs</a></li>
                                                <li><a href="form-checkbox-radios.html">Checkbox & Radios</a></li>
                                                <li><a href="form-input-groups.html">Input Groups</a></li>
                                                <li><a href="form-grid-gutters.html">Grid & Gutters</a></li>
                                                <li><a href="form-select.html">Form Select</a></li>
                                                <li><a href="form-mask.html">Input Masks</a></li>
                                                <li><a href="form-fileupload.html">File Uploads</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">Layouts<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="form-horizontal.html">Horizontal Form</a></li>
                                                <li><a href="form-vertical.html">Vertical Form</a></li>
                                                <li><a href="form-floating-labels.html">Floating Labels</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="form-validation.html">Form Validation</a></li>
                                        <li><a href="form-select2.html">Select2</a></li>
                                        <li><a href="form-wizard.html">Form Wizard</a></li>
                                        <li><a href="form-pickers.html">Form Picker</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-table fs-16 me-2"></i><span>Tables</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="tables-basic.html">Basic Tables </a></li>
                                        <li><a href="data-tables.html">Data Table </a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-map-pin-pin fs-16 me-2"></i><span>Maps</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="maps-vector.html">Vector</a></li>
                                        <li><a href="maps-leaflet.html">Leaflet</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Help</h6>
                            <ul>
                                <li><a href="javascript:void(0);"><i
                                            class="ti ti-file-text fs-16 me-2"></i><span>Documentation</span></a></li>
                                <li><a href="javascript:void(0);"><i
                                            class="ti ti-exchange fs-16 me-2"></i><span>Changelog </span><span
                                            class="badge bg-primary badge-xs text-white fs-10 ms-2">v2.0.9</span></a>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-menu-2 fs-16 me-2"></i><span>Multi
                                            Level</span><span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="javascript:void(0);">Level 1.1</a></li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Level 1.2<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="javascript:void(0);">Level 2.1</a></li>
                                                <li class="submenu submenu-two submenu-three"><a
                                                        href="javascript:void(0);">Level 2.2<span
                                                            class="menu-arrow inside-submenu inside-submenu-two"></span></a>
                                                    <ul>
                                                        <li><a href="javascript:void(0);">Level 3.1</a></li>
                                                        <li><a href="javascript:void(0);">Level 3.2</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- /Sidebar -->

        <!-- Horizontal Sidebar -->
        <div class="sidebar sidebar-horizontal d-none" id="horizontal-menu">
            <div id="sidebar-menu-3" class="sidebar-menu">
                <div class="main-menu">
                    <ul class="nav-menu">
                        <li class="submenu">
                            <a href="index.html"><i class="ti ti-layout-grid fs-16 me-2"></i><span> Main Menu</span>
                                <span class="menu-arrow"></span></a>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="active subdrop"><span>Dashboard</span> <span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="index.html" class="active">Admin Dashboard</a></li>
                                        <li><a href="admin-dashboard.html">Admin Dashboard 2</a></li>
                                        <li><a href="sales-dashboard.html">Sales Dashboard</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Super Admin</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="dashboard.html">Dashboard</a></li>
                                        <li><a href="companies.html">Companies</a></li>
                                        <li><a href="subscription.html">Subscriptions</a></li>
                                        <li><a href="packages.html">Packages</a></li>
                                        <li><a href="domain.html">Domain</a></li>
                                        <li><a href="purchase-transaction.html">Purchase Transaction</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Application</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="chat.html">Chat</a></li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Call<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="video-call.html">Video Call</a></li>
                                                <li><a href="audio-call.html">Audio Call</a></li>
                                                <li><a href="call-history.html">Call History</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="calendar.html">Calendar</a></li>
                                        <li><a href="contacts.html">Contacts</a></li>
                                        <li><a href="email.html">Email</a></li>
                                        <li><a href="todo.html">To Do</a></li>
                                        <li><a href="notes.html">Notes</a></li>
                                        <li><a href="file-manager.html">File Manager</a></li>
                                        <li><a href="projects.html">Projects</a></li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Ecommerce<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="products.html">Products</a></li>
                                                <li><a href="orders.html">Orders</a></li>
                                                <li><a href="customers.html">Customers</a></li>
                                                <li><a href="cart.html">Cart</a></li>
                                                <li><a href="checkout.html">Checkout</a></li>
                                                <li><a href="wishlist.html">Wishlist</a></li>
                                                <li><a href="reviews.html">Reviews</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="social-feed.html">Social Feed</a></li>
                                        <li><a href="search-list.html">Search List</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);"><i
                                    class="ti ti-layout-sidebar-right-collapse fs-16 me-2"></i><span>Layouts</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="layout-horizontal.html">Horizontal</a></li>
                                <li><a href="layout-detached.html">Detached</a></li>
                                <li><a href="layout-two-column.html">Two Column</a></li>
                                <li><a href="layout-hovered.html">Hovered</a></li>
                                <li><a href="layout-boxed.html">Boxed</a></li>
                                <li><a href="layout-rtl.html">RTL</a></li>
                                <li><a href="layout-dark.html">Dark</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);"><i class="ti ti-brand-unity fs-16 me-2"></i><span> Inventory
                                </span> <span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="product-list.html"><span>Products</span></a></li>
                                <li><a href="add-product.html"><span>Create Product</span></a></li>
                                <li><a href="expired-products.html"><span>Expired Products</span></a></li>
                                <li><a href="low-stocks.html"><span>Low Stocks</span></a></li>
                                <li><a href="category-list.html"><span>Category</span></a></li>
                                <li><a href="sub-categories.html"><span>Sub Category</span></a></li>
                                <li><a href="brand-list.html"><span>Brands</span></a></li>
                                <li><a href="units.html"><span>Units</span></a></li>
                                <li><a href="varriant-attributes.html"><span>Variant Attributes</span></a></li>
                                <li><a href="warranty.html"><span>Warranties</span></a></li>
                                <li><a href="barcode.html"><span>Print Barcode</span></a></li>
                                <li><a href="qrcode.html"><span>Print QR Code</span></a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);"><i class="ti ti-layout-grid fs-16 me-2"></i><span>Sales
                                    &amp; Purchase</span> <span class="menu-arrow"></span></a>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Stock</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="manage-stocks.html"><span>Manage Stock</span></a></li>
                                        <li><a href="stock-adjustment.html"><span>Stock Adjustment</span></a></li>
                                        <li><a href="stock-transfer.html"><span>Stock Transfer</span></a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Sales</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Sales</span><span
                                                    class="menu-arrow"></span></a>
                                            <ul>
                                                <li><a href="online-orders.html">Online Orders</a></li>
                                                <li><a href="pos-orders.html">POS Orders</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="invoice.html"><span>Invoices</span></a></li>
                                        <li><a href="sales-returns.html"><span>Sales Return</span></a></li>
                                        <li><a href="quotation-list.html"><span>Quotation</span></a></li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>POS</span><span
                                                    class="menu-arrow"></span></a>
                                            <ul>
                                                <li><a href="pos.html">POS 1</a></li>
                                                <li><a href="pos-2.html">POS 2</a></li>
                                                <li><a href="pos-3.html">POS 3</a></li>
                                                <li><a href="pos-4.html">POS 4</a></li>
                                                <li><a href="pos-5.html">POS 5</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Promo</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="coupons.html"><span>Coupons</span></a></li>
                                        <li><a href="gift-cards.html"><span>Gift Cards</span></a></li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Discount</span><span
                                                    class="menu-arrow"></span></a>
                                            <ul>
                                                <li><a href="discount-plan.html">Discount Plan</a></li>
                                                <li><a href="discount.html">Discount</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Purchase</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="purchase-list.html"><span>Purchases</span></a></li>
                                        <li><a href="purchase-order-report.html"><span>Purchase Order</span></a></li>
                                        <li><a href="purchase-returns.html"><span>Purchase Return</span></a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Expenses</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="expense-list.html">Expenses</a></li>
                                        <li><a href="expense-category.html">Expense Category</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Income</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="income.html">Income</a></li>
                                        <li><a href="income-category.html">Income Category</a></li>
                                    </ul>
                                </li>
                                <li><a href="account-list.html"><span>Bank Accounts</span></a></li>
                                <li><a href="money-transfer.html"><span>Money Transfer</span></a></li>
                                <li><a href="balance-sheet.html"><span>Balance Sheet</span></a></li>
                                <li><a href="trial-balance.html"><span>Trial Balance</span></a></li>
                                <li><a href="cash-flow.html"><span>Cash Flow</span></a></li>
                                <li><a href="account-statement.html"><span>Account Statement</span></a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);"><i class="ti ti-users-group fs-16 me-2"></i><span>UI
                                    Interface</span> <span class="menu-arrow"></span></a>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Base UI</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="ui-alerts.html">Alerts</a></li>
                                        <li><a href="ui-accordion.html">Accordion</a></li>
                                        <li><a href="ui-avatar.html">Avatar</a></li>
                                        <li><a href="ui-badges.html">Badges</a></li>
                                        <li><a href="ui-borders.html">Border</a></li>
                                        <li><a href="ui-buttons.html">Buttons</a></li>
                                        <li><a href="ui-buttons-group.html">Button Group</a></li>
                                        <li><a href="ui-breadcrumb.html">Breadcrumb</a></li>
                                        <li><a href="ui-cards.html">Card</a></li>
                                        <li><a href="ui-carousel.html">Carousel</a></li>
                                        <li><a href="ui-colors.html">Colors</a></li>
                                        <li><a href="ui-dropdowns.html">Dropdowns</a></li>
                                        <li><a href="ui-grid.html">Grid</a></li>
                                        <li><a href="ui-images.html">Images</a></li>
                                        <li><a href="ui-lightbox.html">Lightbox</a></li>
                                        <li><a href="ui-media.html">Media</a></li>
                                        <li><a href="ui-modals.html">Modals</a></li>
                                        <li><a href="ui-offcanvas.html">Offcanvas</a></li>
                                        <li><a href="ui-pagination.html">Pagination</a></li>
                                        <li><a href="ui-popovers.html">Popovers</a></li>
                                        <li><a href="ui-progress.html">Progress</a></li>
                                        <li><a href="ui-placeholders.html">Placeholders</a></li>
                                        <li><a href="ui-rangeslider.html">Range Slider</a></li>
                                        <li><a href="ui-spinner.html">Spinner</a></li>
                                        <li><a href="ui-sweetalerts.html">Sweet Alerts</a></li>
                                        <li><a href="ui-nav-tabs.html">Tabs</a></li>
                                        <li><a href="ui-toasts.html">Toasts</a></li>
                                        <li><a href="ui-tooltips.html">Tooltips</a></li>
                                        <li><a href="ui-typography.html">Typography</a></li>
                                        <li><a href="ui-video.html">Video</a></li>
                                        <li><a href="ui-sortable.html">Sortable</a></li>
                                        <li><a href="ui-swiperjs.html">Swiperjs</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Advanced UI</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="ui-ribbon.html">Ribbon</a></li>
                                        <li><a href="ui-clipboard.html">Clipboard</a></li>
                                        <li><a href="ui-drag-drop.html">Drag & Drop</a></li>
                                        <li><a href="ui-rangeslider.html">Range Slider</a></li>
                                        <li><a href="ui-rating.html">Rating</a></li>
                                        <li><a href="ui-text-editor.html">Text Editor</a></li>
                                        <li><a href="ui-counter.html">Counter</a></li>
                                        <li><a href="ui-scrollbar.html">Scrollbar</a></li>
                                        <li><a href="ui-stickynote.html">Sticky Note</a></li>
                                        <li><a href="ui-timeline.html">Timeline</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Charts</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="chart-apex.html">Apex Charts</a></li>
                                        <li><a href="chart-c3.html">Chart C3</a></li>
                                        <li><a href="chart-js.html">Chart Js</a></li>
                                        <li><a href="chart-morris.html">Morris Charts</a></li>
                                        <li><a href="chart-flot.html">Flot Charts</a></li>
                                        <li><a href="chart-peity.html">Peity Charts</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Icons</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="icon-fontawesome.html">Fontawesome Icons</a></li>
                                        <li><a href="icon-feather.html">Feather Icons</a></li>
                                        <li><a href="icon-ionic.html">Ionic Icons</a></li>
                                        <li><a href="icon-material.html">Material Icons</a></li>
                                        <li><a href="icon-pe7.html">Pe7 Icons</a></li>
                                        <li><a href="icon-simpleline.html">Simpleline Icons</a></li>
                                        <li><a href="icon-themify.html">Themify Icons</a></li>
                                        <li><a href="icon-weather.html">Weather Icons</a></li>
                                        <li><a href="icon-typicon.html">Typicon Icons</a></li>
                                        <li><a href="icon-flag.html">Flag Icons</a></li>
                                        <li><a href="icon-tabler.html">Tabler Icons</a></li>
                                        <li><a href="icon-bootstrap.html">Bootstrap Icons</a></li>
                                        <li><a href="icon-remix.html">Remix Icons</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span> Forms</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);"><span>Form Elements</span><span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="form-basic-inputs.html">Basic Inputs</a></li>
                                                <li><a href="form-checkbox-radios.html">Checkbox & Radios</a></li>
                                                <li><a href="form-input-groups.html">Input Groups</a></li>
                                                <li><a href="form-grid-gutters.html">Grid & Gutters</a></li>
                                                <li><a href="form-select.html">Form Select</a></li>
                                                <li><a href="form-mask.html">Input Masks</a></li>
                                                <li><a href="form-fileupload.html">File Uploads</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);"><span> Layouts</span><span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="form-horizontal.html">Horizontal Form</a></li>
                                                <li><a href="form-vertical.html">Vertical Form</a></li>
                                                <li><a href="form-floating-labels.html">Floating Labels</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="form-validation.html">Form Validation</a></li>
                                        <li><a href="form-select2.html">Select2</a></li>
                                        <li><a href="form-wizard.html">Form Wizard</a></li>
                                        <li><a href="form-pickers.html">Form Picker</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Tables</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="tables-basic.html">Basic Tables </a></li>
                                        <li><a href="data-tables.html">Data Table </a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Maps</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="maps-vector.html">Vector</a></li>
                                        <li><a href="maps-leaflet.html">Leaflet</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);"><i
                                    class="ti ti-page-break fs-16 me-2"></i><span>Pages</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="profile.html"><span>Profile</span></a></li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Authentication</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Login<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="signin.html">Cover</a></li>
                                                <li><a href="signin-2.html">Illustration</a></li>
                                                <li><a href="signin-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Register<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="register.html">Cover</a></li>
                                                <li><a href="register-2.html">Illustration</a></li>
                                                <li><a href="register-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Forgot
                                                Password<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="forgot-password.html">Cover</a></li>
                                                <li><a href="forgot-password-2.html">Illustration</a></li>
                                                <li><a href="forgot-password-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Reset
                                                Password<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="reset-password.html">Cover</a></li>
                                                <li><a href="reset-password-2.html">Illustration</a></li>
                                                <li><a href="reset-password-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Email
                                                Verification<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="email-verification.html">Cover</a></li>
                                                <li><a href="email-verification-2.html">Illustration</a></li>
                                                <li><a href="email-verification-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">2 Step
                                                Verification<span class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="two-step-verification.html">Cover</a></li>
                                                <li><a href="two-step-verification-2.html">Illustration</a></li>
                                                <li><a href="two-step-verification-3.html">Basic</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="lock-screen.html">Lock Screen</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Error</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="error-404.html">404 Error </a></li>
                                        <li><a href="error-500.html">500 Error </a></li>
                                    </ul>
                                </li>
                                <li><a href="blank-page.html"><span>Blank Page</span> </a></li>
                                <li><a href="pricing.html"><span>Pricing</span> </a></li>
                                <li><a href="coming-soon.html"><span>Coming Soon</span> </a></li>
                                <li><a href="under-maintenance.html"><span>Under Maintenance</span> </a></li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Content</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Pages</span><span
                                                    class="menu-arrow"></span></a>
                                            <ul>
                                                <li><a href="pages.html">Pages</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Blog</span><span
                                                    class="menu-arrow"></span></a>
                                            <ul>
                                                <li><a href="all-blog.html">All Blog</a></li>
                                                <li><a href="blog-tag.html">Blog Tags</a></li>
                                                <li><a href="blog-categories.html">Categories</a></li>
                                                <li><a href="blog-comments.html">Blog Comments</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu">
                                            <a href="javascript:void(0);"><span>Location</span><span
                                                    class="menu-arrow"></span></a>
                                            <ul>
                                                <li><a href="countries.html">Countries</a></li>
                                                <li><a href="states.html">States</a></li>
                                                <li><a href="cities.html">Cities</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="testimonials.html"><span>Testimonials</span></a></li>
                                        <li><a href="faq.html"><span>FAQ</span></a></li>

                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Employees</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="employees-grid.html"><span>Employees</span></a></li>
                                        <li><a href="department-grid.html"><span>Departments</span></a></li>
                                        <li><a href="designation.html"><span>Designation</span></a></li>
                                        <li><a href="shift.html"><span>Shifts</span></a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Attendence</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="attendance-employee.html">Employee Attendence</a></li>
                                        <li><a href="attendance-admin.html">Admin Attendence</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Leaves &amp; Holidays</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="leaves-admin.html">Admin Leaves</a></li>
                                        <li><a href="leaves-employee.html">Employee Leaves</a></li>
                                        <li><a href="leave-types.html">Leave Types</a></li>
                                        <li><a href="holidays.html"><span>Holidays</span></a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="employee-salary.html"><span>Payroll</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="employee-salary.html">Employee Salary</a></li>
                                        <li><a href="payslip.html">Payslip</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);"><i
                                    class="ti ti-chart-bar fs-16 me-2"></i><span>Reports</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Sales Report</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="sales-report.html">Sales Report</a></li>
                                        <li><a href="best-seller.html">Best Seller</a></li>
                                    </ul>
                                </li>
                                <li><a href="purchase-report.html"><span>Purchase report</span></a></li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Inventory Report</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="inventory-report.html">Inventory Report</a></li>
                                        <li><a href="stock-history.html">Stock History</a></li>
                                        <li><a href="sold-stock.html">Sold Stock</a></li>
                                    </ul>
                                </li>
                                <li><a href="invoice-report.html"><span>Invoice Report</span></a></li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Supplier Report</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="supplier-report.html">Supplier Report</a></li>
                                        <li><a href="supplier-due-report.html">Supplier Due Report</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Customer Report</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="customer-report.html">Customer Report</a></li>
                                        <li><a href="customer-due-report.html">Customer Due Report</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Product Report</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="product-report.html">Product Report</a></li>
                                        <li><a href="product-expiry-report.html">Product Expiry Report</a></li>
                                        <li><a href="product-quantity-alert.html">Product Quantity Alert</a></li>
                                    </ul>
                                </li>
                                <li><a href="expense-report.html"><span>Expense Report</span></a></li>
                                <li><a href="income-report.html"><span>Income Report</span></a></li>
                                <li><a href="tax-reports.html"><span>Tax Report</span></a></li>
                                <li><a href="profit-and-loss.html"><span>Profit & Loss</span></a></li>
                                <li><a href="annual-report.html"><span>Annual Report</span></a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);"><i
                                    class="ti ti-settings fs-16 me-2"></i><span>Settings</span><span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>General Settings</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="general-settings.html">Profile</a></li>
                                        <li><a href="security-settings.html">Security</a></li>
                                        <li><a href="notification.html">Notifications</a></li>
                                        <li><a href="connected-apps.html">Connected Apps</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Website Settings</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="system-settings.html">System Settings</a></li>
                                        <li><a href="company-settings.html">Company Settings </a></li>
                                        <li><a href="localization-settings.html">Localization</a></li>
                                        <li><a href="prefixes.html">Prefixes</a></li>
                                        <li><a href="preference.html">Preference</a></li>
                                        <li><a href="appearance.html">Appearance</a></li>
                                        <li><a href="social-authentication.html">Social Authentication</a></li>
                                        <li><a href="language-settings.html">Language</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>App Settings</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Invoice<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="invoice-settings.html">Invoice Settings</a></li>
                                                <li><a href="invoice-template.html">Invoice Template</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="printer-settings.html">Printer</a></li>
                                        <li><a href="pos-settings.html">POS</a></li>
                                        <li><a href="custom-fields.html">Custom Fields</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>System Settings</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Email<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="email-settings.html">Email Settings</a></li>
                                                <li><a href="email-template.html">Email Template</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">SMS<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="sms-settings.html">SMS Settings</a></li>
                                                <li><a href="sms-template.html">SMS Template</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="otp-settings.html">OTP</a></li>
                                        <li><a href="gdpr-settings.html">GDPR Cookies</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Financial Settings</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="payment-gateway-settings.html">Payment Gateway</a></li>
                                        <li><a href="bank-settings-grid.html">Bank Accounts</a></li>
                                        <li><a href="tax-rates.html">Tax Rates</a></li>
                                        <li><a href="currency-settings.html">Currencies</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><span>Other Settings</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="storage-settings.html">Storage</a></li>
                                        <li><a href="ban-ip-address.html">Ban IP Address</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="signin.html"><span>Logout</span> </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- /Horizontal Sidebar -->

        <!-- Two Col Sidebar -->
        <div class="two-col-sidebar d-none" id="two-col-sidebar">
            <div class="sidebar sidebar-twocol">
                <div class="twocol-mini">
                    <div class="sidebar-left slimscroll">
                        <div class="nav flex-column align-items-center nav-pills" id="sidebar-tabs" role="tablist"
                            aria-orientation="vertical">
                            <a href="#" class="nav-link active" title="Dashboard" data-bs-toggle="tab"
                                data-bs-target="#dashboard">
                                <i class="ti ti-smart-home"></i>
                            </a>
                            <a href="#" class="nav-link " title="Super Admin" data-bs-toggle="tab"
                                data-bs-target="#super-admin">
                                <i class="ti ti-user-star"></i>
                            </a>
                            <a href="#" class="nav-link " title="Apps" data-bs-toggle="tab"
                                data-bs-target="#application">
                                <i class="ti ti-layout-grid-add"></i>
                            </a>
                            <a href="#" class="nav-link" title="Layout" data-bs-toggle="tab"
                                data-bs-target="#layout">
                                <i class="ti ti-layout-board-split"></i>
                            </a>
                            <a href="#" class="nav-link" title="Inventory" data-bs-toggle="tab"
                                data-bs-target="#inventory">
                                <i class="ti ti-table-plus"></i>
                            </a>
                            <a href="#" class="nav-link" title="Stock" data-bs-toggle="tab"
                                data-bs-target="#stock">
                                <i class="ti ti-stack-3"></i>
                            </a>
                            <a href="#" class="nav-link" title="Sales" data-bs-toggle="tab"
                                data-bs-target="#sales">
                                <i class="ti ti-device-laptop"></i>
                            </a>
                            <a href="#" class="nav-link" title="Finance" data-bs-toggle="tab"
                                data-bs-target="#finance">
                                <i class="ti ti-shopping-cart-dollar"></i>
                            </a>
                            <a href="#" class="nav-link" title="Hrm" data-bs-toggle="tab"
                                data-bs-target="#hrm">
                                <i class="ti ti-cash"></i>
                            </a>
                            <a href="#" class="nav-link" title="Reports" data-bs-toggle="tab"
                                data-bs-target="#reports">
                                <i class="ti ti-license"></i>
                            </a>
                            <a href="#" class="nav-link" title="Pages" data-bs-toggle="tab"
                                data-bs-target="#pages">
                                <i class="ti ti-page-break"></i>
                            </a>
                            <a href="#" class="nav-link" title="Settings" data-bs-toggle="tab"
                                data-bs-target="#settings">
                                <i class="ti ti-lock-check"></i>
                            </a>
                            <a href="#" class="nav-link " title="UI Elements" data-bs-toggle="tab"
                                data-bs-target="#ui-elements">
                                <i class="ti ti-ux-circle"></i>
                            </a>
                            <a href="#" class="nav-link" title="Extras" data-bs-toggle="tab"
                                data-bs-target="#extras">
                                <i class="ti ti-vector-triangle"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-right">
                    <!-- Logo -->
                    <div class="sidebar-logo">
                        <a href="index.html" class="logo logo-normal">
                            <img src="assets/img/logo.svg" alt="Img">
                        </a>
                        <a href="index.html" class="logo logo-white">
                            <img src="assets/img/logo-white.svg" alt="Img">
                        </a>
                        <a href="index.html" class="logo-small">
                            <img src="assets/img/logo-small.png" alt="Img">
                        </a>
                    </div>
                    <!-- /Logo -->
                    <div class="sidebar-scroll">
                        <div class="text-center rounded bg-light p-3 mb-3 border">
                            <div class="avatar avatar-lg online mb-3">
                                <img src="assets/img/customer/customer15.jpg" alt="Img"
                                    class="img-fluid rounded-circle">
                            </div>
                            <h6 class="fs-14 fw-bold mb-1">Adrian Herman</h6>
                            <p class="fs-12 mb-0">System Admin</p>
                        </div>
                        <div class="tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="dashboard">
                                <ul>
                                    <li class="menu-title"><span>MAIN</span></li>
                                    <li><a href="index.html" class="active">Admin Dashboard</a></li>
                                    <li><a href="admin-dashboard.html">Admin Dashboard 2</a></li>
                                    <li><a href="sales-dashboard.html">Sales Dashboard</a></li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="super-admin">
                                <ul>
                                    <li class="menu-title"><span>SUPER ADMIN</span></li>
                                    <li><a href="dashboard.html">Dashboard</a></li>
                                    <li><a href="companies.html">Companies</a></li>
                                    <li><a href="subscription.html">Subscriptions</a></li>
                                    <li><a href="packages.html">Packages</a></li>
                                    <li><a href="domain.html">Domain</a></li>
                                    <li><a href="purchase-transaction.html">Purchase Transaction</a></li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="application">
                                <ul>
                                    <li><a href="chat.html">Chat</a></li>
                                    <li class="submenu submenu-two"><a href="javascript:void(0);">Call<span
                                                class="menu-arrow inside-submenu"></span></a>
                                        <ul>
                                            <li><a href="video-call.html">Video Call</a></li>
                                            <li><a href="audio-call.html">Audio Call</a></li>
                                            <li><a href="call-history.html">Call History</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="calendar.html">Calendar</a></li>
                                    <li><a href="contacts.html">Contacts</a></li>
                                    <li><a href="email.html">Email</a></li>
                                    <li><a href="todo.html">To Do</a></li>
                                    <li><a href="notes.html">Notes</a></li>
                                    <li><a href="file-manager.html">File Manager</a></li>
                                    <li><a href="projects.html">Projects</a></li>
                                    <li class="submenu submenu-two"><a href="javascript:void(0);">Ecommerce<span
                                                class="menu-arrow inside-submenu"></span></a>
                                        <ul>
                                            <li><a href="products.html">Products</a></li>
                                            <li><a href="orders.html">Orders</a></li>
                                            <li><a href="customers.html">Customers</a></li>
                                            <li><a href="cart.html">Cart</a></li>
                                            <li><a href="checkout.html">Checkout</a></li>
                                            <li><a href="wishlist.html">Wishlist</a></li>
                                            <li><a href="reviews.html">Reviews</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="social-feed.html">Social Feed</a></li>
                                    <li><a href="search-list.html">Search List</a></li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="layout">
                                <ul>
                                    <li class="menu-title"><span>LAYOUT</span></li>
                                    <li><a href="layout-horizontal.html">Horizontal</a></li>
                                    <li><a href="layout-detached.html">Detached</a></li>
                                    <li><a href="layout-two-column.html">Two Column</a></li>
                                    <li><a href="layout-hovered.html">Hovered</a></li>
                                    <li><a href="layout-boxed.html">Boxed</a></li>
                                    <li><a href="layout-rtl.html">RTL</a></li>
                                    <li><a href="layout-dark.html">Dark</a></li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="inventory">
                                <ul>
                                    <li class="menu-title"><span>Inventory</span></li>
                                    <li><a href="product-list.html"><span>Products</span></a></li>
                                    <li><a href="add-product.html"><span>Create Product</span></a></li>
                                    <li><a href="expired-products.html"><span>Expired Products</span></a></li>
                                    <li><a href="low-stocks.html"><span>Low Stocks</span></a></li>
                                    <li><a href="category-list.html"><span>Category</span></a></li>
                                    <li><a href="sub-categories.html"><span>Sub Category</span></a></li>
                                    <li><a href="brand-list.html"><span>Brands</span></a></li>
                                    <li><a href="units.html"><span>Units</span></a></li>
                                    <li><a href="varriant-attributes.html"><span>Variant Attributes</span></a></li>
                                    <li><a href="warranty.html"><span>Warranties</span></a></li>
                                    <li><a href="barcode.html"><span>Print Barcode</span></a></li>
                                    <li><a href="qrcode.html"><span>Print QR Code</span></a></li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="stock">
                                <ul>
                                    <li class="menu-title"><span>Stock</span></li>
                                    <li><a href="manage-stocks.html"><span>Manage Stock</span></a></li>
                                    <li><a href="stock-adjustment.html"><span>Stock Adjustment</span></a></li>
                                    <li><a href="stock-transfer.html"><span>Stock Transfer</span></a></li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="sales">
                                <ul>
                                    <li class="menu-title"><span>Sales</span></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Sales</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="online-orders.html">Online Orders</a></li>
                                            <li><a href="pos-orders.html">POS Orders</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="invoice.html"><span>Invoices</span></a></li>
                                    <li><a href="sales-returns.html"><span>Sales Return</span></a></li>
                                    <li><a href="quotation-list.html"><span>Quotation</span></a></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>POS</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="pos.html">POS 1</a></li>
                                            <li><a href="pos-2.html">POS 2</a></li>
                                            <li><a href="pos-3.html">POS 3</a></li>
                                            <li><a href="pos-4.html">POS 4</a></li>
                                            <li><a href="pos-5.html">POS 5</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="finance">
                                <ul>
                                    <li class="menu-title"><span>FINANCE & ACCOUNTS</span></li>
                                    <li><a href="coupons.html"><span>Coupons</span></a></li>
                                    <li><a href="gift-cards.html"><span>Gift Cards</span></a></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Discount</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="discount-plan.html">Discount Plan</a></li>
                                            <li><a href="discount.html">Discount</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="purchase-list.html"><span>Purchases</span></a></li>
                                    <li><a href="purchase-order-report.html"><span>Purchase Order</span></a></li>
                                    <li><a href="purchase-returns.html"><span>Purchase Return</span></a></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Expenses</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="expense-list.html">Expenses</a></li>
                                            <li><a href="expense-category.html">Expense Category</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Income</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="income.html">Income</a></li>
                                            <li><a href="income-category.html">Income Category</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="account-list.html"><span>Bank Accounts</span></a></li>
                                    <li><a href="money-transfer.html"><span>Money Transfer</span></a></li>
                                    <li><a href="balance-sheet.html"><span>Balance Sheet</span></a></li>
                                    <li><a href="trial-balance.html"><span>Trial Balance</span></a></li>
                                    <li><a href="cash-flow.html"><span>Cash Flow</span></a></li>
                                    <li><a href="account-statement.html"><span>Account Statement</span></a></li>
                                    <li><a href="customers.html"><span>Customers</span></a></li>
                                    <li><a href="billers.html"><span>Billers</span></a></li>
                                    <li><a href="suppliers.html"><span>Suppliers</span></a></li>
                                    <li><a href="store-list.html"><span>Stores</span></a></li>
                                    <li><a href="warehouse.html"><span>Warehouses</span></a></li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="hrm">
                                <ul>
                                    <li class="menu-title"><span>Hrm</span></li>
                                    <li><a href="employees-grid.html"><span>Employees</span></a></li>
                                    <li><a href="department-grid.html"><span>Departments</span></a></li>
                                    <li><a href="designation.html"><span>Designation</span></a></li>
                                    <li><a href="shift.html"><span>Shifts</span></a></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Attendence</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="attendance-employee.html">Employee</a></li>
                                            <li><a href="attendance-admin.html">Admin</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Leaves</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="leaves-admin.html">Admin Leaves</a></li>
                                            <li><a href="leaves-employee.html">Employee Leaves</a></li>
                                            <li><a href="leave-types.html">Leave Types</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="holidays.html"><span>Holidays</span></a>
                                    </li>
                                    <li class="submenu">
                                        <a href="employee-salary.html"><span>Payroll</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="employee-salary.html">Employee Salary</a></li>
                                            <li><a href="payslip.html">Payslip</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="reports">
                                <ul>
                                    <li class="menu-title"><span>Reports</span></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Sales Report</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="sales-report.html">Sales Report</a></li>
                                            <li><a href="best-seller.html">Best Seller</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="purchase-report.html"><span>Purchase report</span></a></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Inventory Report</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="inventory-report.html">Inventory Report</a></li>
                                            <li><a href="stock-history.html">Stock History</a></li>
                                            <li><a href="sold-stock.html">Sold Stock</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="invoice-report.html"><span>Invoice Report</span></a></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Supplier Report</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="supplier-report.html">Supplier Report</a></li>
                                            <li><a href="supplier-due-report.html">Supplier Due Report</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Customer Report</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="customer-report.html">Customer Report</a></li>
                                            <li><a href="customer-due-report.html">Customer Due Report</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Product Report</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="product-report.html">Product Report</a></li>
                                            <li><a href="product-expiry-report.html">Product Expiry Report</a></li>
                                            <li><a href="product-quantity-alert.html">Product Quantity Alert</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="expense-report.html"><span>Expense Report</span></a></li>
                                    <li><a href="income-report.html"><span>Income Report</span></a></li>
                                    <li><a href="tax-reports.html"><span>Tax Report</span></a></li>
                                    <li><a href="profit-and-loss.html"><span>Profit & Loss</span></a></li>
                                    <li><a href="annual-report.html"><span>Annual Report</span></a></li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="pages">
                                <ul>
                                    <li class="menu-title"><span>Pages</span></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Pages</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="pages.html">Pages</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Blog</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="all-blog.html">All Blog</a></li>
                                            <li><a href="blog-tag.html">Blog Tags</a></li>
                                            <li><a href="blog-categories.html">Categories</a></li>
                                            <li><a href="blog-comments.html">Blog Comments</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Location</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="countries.html">Countries</a></li>
                                            <li><a href="states.html">States</a></li>
                                            <li><a href="cities.html">Cities</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="testimonials.html"><span>Testimonials</span></a></li>
                                    <li><a href="faq.html"><span>FAQ</span></a></li>
                                    <li><a href="users.html"><span>Users</span></a></li>
                                    <li><a href="roles-permissions.html"><span>Roles & Permissions</span></a></li>
                                    <li><a href="delete-account.html"><span>Delete Account Request</span></a></li>
                                    <li><a href="profile.html"><span>Profile</span></a></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Authentication</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li class="submenu submenu-two"><a href="javascript:void(0);">Login<span
                                                        class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="signin.html">Cover</a></li>
                                                    <li><a href="signin-2.html">Illustration</a></li>
                                                    <li><a href="signin-3.html">Basic</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu submenu-two"><a
                                                    href="javascript:void(0);">Register<span
                                                        class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="register.html">Cover</a></li>
                                                    <li><a href="register-2.html">Illustration</a></li>
                                                    <li><a href="register-3.html">Basic</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu submenu-two"><a href="javascript:void(0);">Forgot
                                                    Password<span class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="forgot-password.html">Cover</a></li>
                                                    <li><a href="forgot-password-2.html">Illustration</a></li>
                                                    <li><a href="forgot-password-3.html">Basic</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu submenu-two"><a href="javascript:void(0);">Reset
                                                    Password<span class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="reset-password.html">Cover</a></li>
                                                    <li><a href="reset-password-2.html">Illustration</a></li>
                                                    <li><a href="reset-password-3.html">Basic</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu submenu-two"><a href="javascript:void(0);">Email
                                                    Verification<span class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="email-verification.html">Cover</a></li>
                                                    <li><a href="email-verification-2.html">Illustration</a></li>
                                                    <li><a href="email-verification-3.html">Basic</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu submenu-two"><a href="javascript:void(0);">2 Step
                                                    Verification<span class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="two-step-verification.html">Cover</a></li>
                                                    <li><a href="two-step-verification-2.html">Illustration</a></li>
                                                    <li><a href="two-step-verification-3.html">Basic</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="lock-screen.html">Lock Screen</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Error Pages</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="error-404.html">404 Error </a></li>
                                            <li><a href="error-500.html">500 Error </a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="blank-page.html"><span>Blank Page</span> </a>
                                    </li>
                                    <li>
                                        <a href="pricing.html"><span>Pricing</span> </a>
                                    </li>
                                    <li>
                                        <a href="coming-soon.html"><span>Coming Soon</span> </a>
                                    </li>
                                    <li>
                                        <a href="under-maintenance.html"><span>Under Maintenance</span> </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="settings">
                                <ul>
                                    <li class="menu-title"><span>Settings</span></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>General Settings</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="general-settings.html">Profile</a></li>
                                            <li><a href="security-settings.html">Security</a></li>
                                            <li><a href="notification.html">Notifications</a></li>
                                            <li><a href="connected-apps.html">Connected Apps</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Website Settings</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="system-settings.html">System Settings</a></li>
                                            <li><a href="company-settings.html">Company Settings </a></li>
                                            <li><a href="localization-settings.html">Localization</a></li>
                                            <li><a href="prefixes.html">Prefixes</a></li>
                                            <li><a href="preference.html">Preference</a></li>
                                            <li><a href="appearance.html">Appearance</a></li>
                                            <li><a href="social-authentication.html">Social Authentication</a></li>
                                            <li><a href="language-settings.html">Language</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
                                            <span>App Settings</span><span class="menu-arrow"></span>
                                        </a>
                                        <ul>
                                            <li class="submenu submenu-two"><a
                                                    href="javascript:void(0);">Invoice<span
                                                        class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="invoice-settings.html">Invoice Settings</a></li>
                                                    <li><a href="invoice-template.html">Invoice Template</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="printer-settings.html">Printer</a></li>
                                            <li><a href="pos-settings.html">POS</a></li>
                                            <li><a href="custom-fields.html">Custom Fields</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
                                            <span>System Settings</span><span class="menu-arrow"></span>
                                        </a>
                                        <ul>
                                            <li class="submenu submenu-two"><a href="javascript:void(0);">Email<span
                                                        class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="email-settings.html">Email Settings</a></li>
                                                    <li><a href="email-template.html">Email Template</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu submenu-two"><a href="javascript:void(0);">SMS<span
                                                        class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="sms-settings.html">SMS Settings</a></li>
                                                    <li><a href="sms-template.html">SMS Template</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="otp-settings.html">OTP</a></li>
                                            <li><a href="gdpr-settings.html">GDPR Cookies</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
                                            <span>Financial Settings</span><span class="menu-arrow"></span>
                                        </a>
                                        <ul>
                                            <li><a href="payment-gateway-settings.html">Payment Gateway</a></li>
                                            <li><a href="bank-settings-grid.html">Bank Accounts</a></li>
                                            <li><a href="tax-rates.html">Tax Rates</a></li>
                                            <li><a href="currency-settings.html">Currencies</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
                                            <span>Other Settings</span><span class="menu-arrow"></span>
                                        </a>
                                        <ul>
                                            <li><a href="storage-settings.html">Storage</a></li>
                                            <li><a href="ban-ip-address.html">Ban IP Address</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="signin.html"><span>Logout</span> </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="ui-elements">
                                <ul>
                                    <li class="menu-title"><span>Ui Interface</span></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
                                            <span>Base UI</span><span class="menu-arrow"></span>
                                        </a>
                                        <ul>
                                            <li><a href="ui-alerts.html">Alerts</a></li>
                                            <li><a href="ui-accordion.html">Accordion</a></li>
                                            <li><a href="ui-avatar.html">Avatar</a></li>
                                            <li><a href="ui-badges.html">Badges</a></li>
                                            <li><a href="ui-borders.html">Border</a></li>
                                            <li><a href="ui-buttons.html">Buttons</a></li>
                                            <li><a href="ui-buttons-group.html">Button Group</a></li>
                                            <li><a href="ui-breadcrumb.html">Breadcrumb</a></li>
                                            <li><a href="ui-cards.html">Card</a></li>
                                            <li><a href="ui-carousel.html">Carousel</a></li>
                                            <li><a href="ui-colors.html">Colors</a></li>
                                            <li><a href="ui-dropdowns.html">Dropdowns</a></li>
                                            <li><a href="ui-grid.html">Grid</a></li>
                                            <li><a href="ui-images.html">Images</a></li>
                                            <li><a href="ui-lightbox.html">Lightbox</a></li>
                                            <li><a href="ui-media.html">Media</a></li>
                                            <li><a href="ui-modals.html">Modals</a></li>
                                            <li><a href="ui-offcanvas.html">Offcanvas</a></li>
                                            <li><a href="ui-pagination.html">Pagination</a></li>
                                            <li><a href="ui-popovers.html">Popovers</a></li>
                                            <li><a href="ui-progress.html">Progress</a></li>
                                            <li><a href="ui-placeholders.html">Placeholders</a></li>
                                            <li><a href="ui-rangeslider.html">Range Slider</a></li>
                                            <li><a href="ui-spinner.html">Spinner</a></li>
                                            <li><a href="ui-sweetalerts.html">Sweet Alerts</a></li>
                                            <li><a href="ui-nav-tabs.html">Tabs</a></li>
                                            <li><a href="ui-toasts.html">Toasts</a></li>
                                            <li><a href="ui-tooltips.html">Tooltips</a></li>
                                            <li><a href="ui-typography.html">Typography</a></li>
                                            <li><a href="ui-video.html">Video</a></li>
                                            <li><a href="ui-sortable.html">Sortable</a></li>
                                            <li><a href="ui-swiperjs.html">Swiperjs</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
                                            <span>Advanced UI</span><span class="menu-arrow"></span>
                                        </a>
                                        <ul>
                                            <li><a href="ui-ribbon.html">Ribbon</a></li>
                                            <li><a href="ui-clipboard.html">Clipboard</a></li>
                                            <li><a href="ui-drag-drop.html">Drag & Drop</a></li>
                                            <li><a href="ui-rangeslider.html">Range Slider</a></li>
                                            <li><a href="ui-rating.html">Rating</a></li>
                                            <li><a href="ui-text-editor.html">Text Editor</a></li>
                                            <li><a href="ui-counter.html">Counter</a></li>
                                            <li><a href="ui-scrollbar.html">Scrollbar</a></li>
                                            <li><a href="ui-stickynote.html">Sticky Note</a></li>
                                            <li><a href="ui-timeline.html">Timeline</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
                                            <span>Charts</span><span class="menu-arrow"></span>
                                        </a>
                                        <ul>
                                            <li><a href="chart-apex.html">Apex Charts</a></li>
                                            <li><a href="chart-c3.html">Chart C3</a></li>
                                            <li><a href="chart-js.html">Chart Js</a></li>
                                            <li><a href="chart-morris.html">Morris Charts</a></li>
                                            <li><a href="chart-flot.html">Flot Charts</a></li>
                                            <li><a href="chart-peity.html">Peity Charts</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
                                            <span>Icons</span><span class="menu-arrow"></span>
                                        </a>
                                        <ul>
                                            <li><a href="icon-fontawesome.html">Fontawesome Icons</a></li>
                                            <li><a href="icon-feather.html">Feather Icons</a></li>
                                            <li><a href="icon-ionic.html">Ionic Icons</a></li>
                                            <li><a href="icon-material.html">Material Icons</a></li>
                                            <li><a href="icon-pe7.html">Pe7 Icons</a></li>
                                            <li><a href="icon-simpleline.html">Simpleline Icons</a></li>
                                            <li><a href="icon-themify.html">Themify Icons</a></li>
                                            <li><a href="icon-weather.html">Weather Icons</a></li>
                                            <li><a href="icon-typicon.html">Typicon Icons</a></li>
                                            <li><a href="icon-flag.html">Flag Icons</a></li>
                                            <li><a href="icon-tabler.html">Tabler Icons</a></li>
                                            <li><a href="icon-bootstrap.html">Bootstrap Icons</a></li>
                                            <li><a href="icon-remix.html">Remix Icons</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);">
                                            <span>Forms</span><span class="menu-arrow"></span>
                                        </a>
                                        <ul>
                                            <li class="submenu submenu-two">
                                                <a href="javascript:void(0);">Form Elements<span
                                                        class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="form-basic-inputs.html">Basic Inputs</a></li>
                                                    <li><a href="form-checkbox-radios.html">Checkbox & Radios</a></li>
                                                    <li><a href="form-input-groups.html">Input Groups</a></li>
                                                    <li><a href="form-grid-gutters.html">Grid & Gutters</a></li>
                                                    <li><a href="form-select.html">Form Select</a></li>
                                                    <li><a href="form-mask.html">Input Masks</a></li>
                                                    <li><a href="form-fileupload.html">File Uploads</a></li>
                                                </ul>
                                            </li>
                                            <li class="submenu submenu-two">
                                                <a href="javascript:void(0);">Layouts<span
                                                        class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="form-horizontal.html">Horizontal Form</a></li>
                                                    <li><a href="form-vertical.html">Vertical Form</a></li>
                                                    <li><a href="form-floating-labels.html">Floating Labels</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="form-validation.html">Form Validation</a></li>
                                            <li><a href="form-select2.html">Select2</a></li>
                                            <li><a href="form-wizard.html">Form Wizard</a></li>
                                            <li><a href="form-pickers.html">Form Picker</a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Tables</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="tables-basic.html">Basic Tables </a></li>
                                            <li><a href="data-tables.html">Data Table </a></li>
                                        </ul>
                                    </li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Maps</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="maps-vector.html">Vector</a></li>
                                            <li><a href="maps-leaflet.html">Leaflet</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="extras">
                                <ul>
                                    <li class="menu-title"><span>Help</span></li>
                                    <li><a href="javascript:void(0);"><span>Documentation</span></a></li>
                                    <li><a href="javascript:void(0);"><span>Changelog v2.0.9</span></a></li>
                                    <li class="submenu">
                                        <a href="javascript:void(0);"><span>Multi Level</span><span
                                                class="menu-arrow"></span></a>
                                        <ul>
                                            <li><a href="javascript:void(0);">Level 1.1</a></li>
                                            <li class="submenu submenu-two"><a href="javascript:void(0);">Level
                                                    1.2<span class="menu-arrow inside-submenu"></span></a>
                                                <ul>
                                                    <li><a href="javascript:void(0);">Level 2.1</a></li>
                                                    <li class="submenu submenu-two submenu-three"><a
                                                            href="javascript:void(0);">Level 2.2<span
                                                                class="menu-arrow inside-submenu inside-submenu-two"></span></a>
                                                        <ul>
                                                            <li><a href="javascript:void(0);">Level 3.1</a></li>
                                                            <li><a href="javascript:void(0);">Level 3.2</a></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Two Col Sidebar -->

        <div class="page-wrapper pos-pg-wrapper ms-0">
            <div class="content pos-design p-0">

                <div class="row pos-wrapper">






                    <!-- Products -->
                    <div class="col-md-12 col-lg-7 col-xl-8 d-flex">
                        <div class="pos-categories tabs_wrapper p-0 flex-fill">
                            <div class="content-wrap">
                                <div class="tab-wrap">
                                    <ul class="nav flex-column nav-pills category-list" id="category-tabs">
                                        <li class="nav-item mb-2">
                                            <a class="nav-link category-tab active" data-id="all"
                                                href="javascript:void(0);">All</a>
                                        </li>
                                        @foreach ($categories as $category)
                                            <li class="nav-item mb-2">
                                                <a class="nav-link category-tab" data-id="{{ $category->id }}"
                                                    href="javascript:void(0);">
                                                    {{ $category->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="tab-content-wrap">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                        <div class="mb-3">
                                            <h5 class="mb-1">Welcome, {{ Auth::user()->name }}</h5>
                                            <p>{{ \Carbon\Carbon::now()->format('F d, Y') }}</p>

                                        </div>
                                        <div class="d-flex align-items-center flex-wrap mb-2">
                                            <div class="input-icon-start search-pos position-relative mb-2 me-3">
                                                <span class="input-icon-addon">
                                                    <i class="ti ti-search"></i>
                                                </span>
                                                <input type="text" class="form-control"
                                                    placeholder="Search Product">
                                            </div>
                                            <a href="javascript:void(0);" id="view-all-brands"
                                                class="btn btn-sm btn-dark mb-2 me-2">
                                                <i class="ti ti-tag me-1"></i>View All Brands
                                            </a>

                                        </div>
                                    </div>


                                    <div class="pos-products">
                                        <div class="tabs_container">
                                            <div class="tab_content active" data-tab="all">
                                                <!-- Products List -->
                                                <div class="row g-3" id="product-list">
                                                    @foreach ($products as $product)
                                                        <div class="col-xxl-3 col-xl-4 col-md-6">
                                                            <div class="product-info card mb-0 add-to-cart"
                                                                data-id="{{ $product->id }}"
                                                                data-name="{{ $product->name }}"
                                                                data-price="{{ $product->price }}">
                                                                <a href="javascript:void(0);" class="pro-img">
                                                                    <img src="{{ asset('storage/' . optional($product->product_media->first())->file_path ?? 'default.jpg') }}"
                                                                        alt="Product">
                                                                </a>
                                                                <h6 class="cat-name">
                                                                    {{ $product->category->name ?? '-' }}</h6>
                                                                <h6 class="product-name">{{ $product->name }}</h6>
                                                                <p>${{ number_format($product->price, 2) }}</p>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Products -->

                    <!-- Order Details -->
                    <div class="col-md-12 col-lg-5 col-xl-4 ps-0 theiaStickySidebar d-lg-flex">
                        <aside class="product-order-list bg-secondary-transparent flex-fill">
                            <div class="card">
                                <div class="card-body">
                                    <div class="order-head d-flex align-items-center justify-content-between w-100">
                                        <div>
                                            <h3>Order List</h3>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge badge-dark fs-10 fw-medium badge-xs">#ORD123</span>
                                            <a class="link-danger fs-16" href="javascript:void(0);"><i
                                                    class="ti ti-trash-x-filled"></i></a>
                                        </div>
                                    </div>
                                    <div class="customer-info block-section">
                                        <h5 class="mb-2">Customer Information</h5>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="flex-grow-1">
                                                <select class="select form-select">
                                                    <option selected>Walk in Customer</option>
                                                    @foreach ($customers as $customer)
                                                        <option value="{{ $customer->id }}">
                                                            {{ $customer->first_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <a href="#" class="btn btn-teal btn-icon fs-20"
                                                data-bs-toggle="modal" data-bs-target="#create"><i
                                                    class="ti ti-user-plus"></i></a>
                                            <a href="#" class="btn btn-info btn-icon fs-20"
                                                data-bs-toggle="modal" data-bs-target="#barcode"><i
                                                    class="ti ti-scan"></i></a>
                                        </div>
                                        {{-- <div
                                            class="customer-item border border-orange bg-orange-100 d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3">
                                            <div>
                                                <h6 class="fs-16 fw-bold mb-1">James Anderson</h6>
                                                <div class="d-inline-flex align-items-center gap-2 customer-bonus">
                                                    <p class="fs-13 d-inline-flex align-items-center gap-1">Bonus
                                                        :<span class="badge bg-cyan fs-13 fw-bold p-1">148</span> </p>
                                                    <p class="fs-13 d-inline-flex align-items-center gap-1">Loyality
                                                        :<span class="badge bg-teal fs-13 fw-bold p-1">$20</span> </p>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="btn btn-orange btn-sm">Apply</a>
                                            <a href="javascript:void(0);" class="close-icon"><i
                                                    class="ti ti-x"></i></a>
                                        </div> --}}
                                    </div>
                                    <div class="product-added block-section">
                                        <div class="head-text d-flex align-items-center justify-content-between mb-3">
                                            <div class="d-flex align-items-center">
                                                <h5 class="me-2">Order Details</h5>
                                                <div
                                                    class="badge bg-light text-gray-9 fs-12 fw-semibold py-2 border rounded">
                                                    Items : <span class="text-teal">3</span></div>
                                            </div>
                                            <a href="javascript:void(0);"
                                                class="d-flex align-items-center clear-icon fs-10 fw-medium">Clear
                                                all</a>
                                        </div>
                                        <div class="product-wrap">
                                            <div class="empty-cart">
                                                <div class="fs-24 mb-1">
                                                    <i class="ti ti-shopping-cart"></i>
                                                </div>
                                                <p class="fw-bold">No Products Selected</p>
                                            </div>
                                            <div class="product-list border-0 p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-borderless">
                                                        <thead>
                                                            <tr>
                                                                <th class="fw-bold bg-light">Item</th>
                                                                <th class="fw-bold bg-light">QTY</th>
                                                                <th class="fw-bold bg-light text-end">Cost</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="cart-items">



                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div
                                            class="discount-item d-flex align-items-center justify-content-between  bg-purple-transparent mt-3 flex-wrap gap-2">
                                            <div class="d-flex align-items-center">
                                                <span class="bg-purple discount-icon br-5 flex-shrink-0 me-2">
                                                    <img src="assets/img/icons/discount-icon.svg" alt="img">
                                                </span>
                                                <div>
                                                    <h6 class="fs-14 fw-bold text-purple mb-1">Discount 5%</h6>
                                                    <p class="mb-0">For $20 Minimum Purchase, all Items
                                                    <p>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="close-icon"><i
                                                    class="ti ti-trash"></i></a>
                                        </div> --}}
                                    </div>
                                    <div class="order-total bg-total bg-white p-0">
                                        <h5 class="mb-3">Payment Summary</h5>
                                        <table class="table table-responsive table-borderless">
                                            <tr>
                                                <td>Shipping<a href="#" class="ms-3 link-default"
                                                        data-bs-toggle="modal" data-bs-target="#shipping-cost"><i
                                                            class="ti ti-edit"></i></a></td>
                                                <td id="shipping-value" class="text-gray-9 text-end">$0.00</td>
                                            </tr>
                                            <tr>
                                                <td>Tax<a href="#" class="ms-3 link-default"
                                                        data-bs-toggle="modal" data-bs-target="#order-tax"><i
                                                            class="ti ti-edit"></i></a></td>
                                                <td id="tax-value" class="text-gray-9 text-end">$0.00</td>
                                            </tr>

                                            <tr>
                                                <td><span class="text-danger">Discount</span><a href="#"
                                                        class="ms-3 link-default" data-bs-toggle="modal"
                                                        data-bs-target="#discount"><i class="ti ti-edit"></i></a>
                                                </td>
                                                <td id="discount-value-label" class="text-danger text-end">$0.00
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox"
                                                            role="switch" id="round" >
                                                        <label class="form-check-label"
                                                            for="round">Roundoff</label>
                                                    </div>
                                                </td>
                                                <td class="text-gray-9 text-end">$0.00</td>
                                            </tr>
                                            <tr>
                                                <td>Sub Total</td>
                                                <td id="subtotal-value" class="text-gray-9 text-end">$0.00</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold border-top border-dashed">Total Payable</td>
                                                <td id="total-payable-value"
                                                    class="text-gray-9 fw-bold text-end border-top border-dashed">
                                                    $0.00</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card payment-method">
                                <div class="card-body">
                                    <h5 class="mb-3">Select Payment</h5>
                                    <div class="row align-items-center methods g-2">
                                        <div class="col-sm-6 col-md-4 d-flex">
                                            <a href="javascript:void(0);"
                                                class="payment-item d-flex align-items-center justify-content-center p-2 flex-fill"
                                                data-bs-toggle="modal" data-bs-target="#payment-cash">
                                                <img src="assets/img/icons/cash-icon.svg" class="me-2"
                                                    alt="img">
                                                <p class="fs-14 fw-medium">Cash</p>
                                            </a>
                                        </div>
                                        <div class="col-sm-6 col-md-4 d-flex">
                                            <a href="javascript:void(0);"
                                                class="payment-item d-flex align-items-center justify-content-center p-2 flex-fill"
                                                data-bs-toggle="modal" data-bs-target="#payment-card">
                                                <img src="assets/img/icons/card.svg" class="me-2"
                                                    alt="img">
                                                <p class="fs-14 fw-medium">Card</p>
                                            </a>
                                        </div>
                                      
                                          <div class="col-sm-6 col-md-4 d-flex">
                                            <a href="javascript:void(0);"
                                                class="payment-item d-flex align-items-center justify-content-center p-2 flex-fill"
                                                data-bs-toggle="modal" data-bs-target="#payment-cheque">
                                                <img src="assets/img/icons/cheque.svg" class="me-2"
                                                    alt="img">
                                                <p class="fs-14 fw-medium">Cheque</p>
                                            </a>
                                        </div>
                                        
                                        {{--  --}}
                                       
                                    </div>
                                </div>
                            </div>
                            <div class="btn-row d-flex align-items-center justify-content-between gap-3">
                                <a href="javascript:void(0);"
                                    class="btn btn-white d-flex align-items-center justify-content-center flex-fill m-0"
                                    data-bs-toggle="modal" data-bs-target="#hold-order"><i
                                        class="ti ti-printer me-2"></i>Print Order</a>
                                <a href="javascript:void(0);"
                                    class="btn btn-secondary d-flex align-items-center justify-content-center flex-fill m-0"><i
                                        class="ti ti-shopping-cart me-2"></i>Place Order</a>
                            </div>
                        </aside>
                    </div>
                    <!-- /Order Details -->

                </div>

                <div class="pos-footer bg-white p-3 border-top">
                    <div class="d-flex align-items-center justify-content-center flex-wrap gap-2">
                        <a href="javascript:void(0);"
                            class="btn btn-orange d-inline-flex align-items-center justify-content-center"
                            data-bs-toggle="modal" data-bs-target="#hold-order"><i
                                class="ti ti-player-pause me-2"></i>Hold</a>
                        <a href="javascript:void(0);"
                            class="btn btn-info d-inline-flex align-items-center justify-content-center"><i
                                class="ti ti-trash me-2"></i>Void</a>
                        <a href="javascript:void(0);"
                            class="btn btn-cyan d-flex align-items-center justify-content-center"
                            data-bs-toggle="modal" data-bs-target="#payment-completed"><i
                                class="ti ti-cash-banknote me-2"></i>Payment</a>
                        <a href="javascript:void(0);"
                            class="btn btn-secondary d-inline-flex align-items-center justify-content-center"
                            data-bs-toggle="modal" data-bs-target="#orders"><i
                                class="ti ti-shopping-cart me-2"></i>View Orders</a>
                        <a href="javascript:void(0);"
                            class="btn btn-indigo d-inline-flex align-items-center justify-content-center"
                            data-bs-toggle="modal" data-bs-target="#reset"><i
                                class="ti ti-reload me-2"></i>Reset</a>
                        <a href="javascript:void(0);"
                            class="btn btn-danger d-inline-flex align-items-center justify-content-center"
                            data-bs-toggle="modal" data-bs-target="#recents"><i
                                class="ti ti-refresh-dot me-2"></i>Transaction</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- /Main Wrapper -->


    <!-- Order Tax -->
    <div class="modal fade modal-default" id="order-tax">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order Tax</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="">
                    <div class="modal-body pb-1">
                        <div class="mb-3">
                            <label class="form-label">Order Tax <span class="text-danger">*</span></label>
                            <select class="select">
                                <option>Select</option>
                                <option>No Tax</option>
                                <option>@10</option>
                                <option>@15</option>
                                <option>VAT</option>
                                <option>SLTAX</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-end flex-wrap gap-2">
                        <button type="button" class="btn btn-md btn-secondary"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-md btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Order Tax -->

    <!-- Shipping Cost -->
    <div class="modal fade modal-default" id="shipping-cost">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Shipping Cost</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="">
                    <div class="modal-body pb-1">
                        <div class="mb-3">
                            <label class="form-label">Shipping Cost <span class="text-danger">*</span></label>
                            <input type="text" id="shipping-input" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-end flex-wrap gap-2">
                        <button type="button" class="btn btn-md btn-secondary"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-md btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Shipping Cost -->



    <!-- Discount -->
    <div class="modal fade modal-default" id="discount">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Discount </h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="">
                    <div class="modal-body pb-1">
                        <div class="mb-3">
                            <label class="form-label">Order Discount Type <span class="text-danger">*</span></label>
                            <select id="discount-type" class="form-select">
                                <option value="flat">Flat</option>
                                <option value="percentage">Percentage</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Value <span class="text-danger">*</span></label>
                            <input type="text" id="discount-value" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-end flex-wrap gap-2">
                        <button type="button" class="btn btn-md btn-secondary"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-md btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Discount -->



    
    <!-- Calculator -->
    <div class="modal fade pos-modal" id="calculator" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <div class="calculator-wrap">
                        <div class="p-3">
                            <div class="d-flex align-items-center">
                                <h3>Calculator</h3>
                                <button type="button" class="close" data-bs-dismiss="modal"
                                    aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div>
                                <input class="input" type="text" placeholder="0" readonly>
                            </div>
                        </div>
                        <div class="calculator-body d-flex justify-content-between">
                            <div class="text-center">
                                <button class="btn btn-clear"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; clr()"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">C</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('7')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">7</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('4')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">4</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('1')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">1</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis(',')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">,</button>
                            </div>
                            <div class="text-center">
                                <button class="btn btn-expression"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('/')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">÷</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('8')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">8</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('5')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">5</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('2')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">2</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('00')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">00</button>
                            </div>
                            <div class="text-center">
                                <button class="btn btn-expression"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('%')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">%</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('9')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">9</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('6')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">6</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('3')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">3</button>
                                <button class="btn btn-number"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('.')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">.</button>
                            </div>
                            <div class="text-center">
                                <button class="btn btn-clear"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; back()"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-=""><i
                                        class="ti ti-backspace"></i></button>
                                <button class="btn btn-expression"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('*')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">x</button>
                                <button class="btn btn-expression"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('-')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">-</button>
                                <button class="btn btn-expression"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; dis('+')"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">+</button>
                                <button class="btn btn-clear"
                                    onclick="if (!window.__cfRLUnblockHandlers) return false; solve()"
                                    data-cf-modified-7dd60d2a66b33cb43cdc3ed8-="">=</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Calculator -->
    

    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>

  <script>
    let calcInput = '';

    function dis(val) {
        // Prevent comma (`,`), treat it as thousands separator – ignored in JS math
        if (val === ',') return;

        // Fix: If input is 0, start fresh
        if ($(".calculator-wrap .input").val() === '0') {
            calcInput = '';
        }

        calcInput += val;
        $(".calculator-wrap .input").val(calcInput);
    }

    function clr() {
        calcInput = '';
        $(".calculator-wrap .input").val('0');
    }

    function back() {
        calcInput = calcInput.slice(0, -1);
        $(".calculator-wrap .input").val(calcInput || '0');
    }

    function solve() {
        try {
            let expression = calcInput.replace(/,/g, ''); // remove commas
            let result = eval(expression); // calculate the result

            // Round to 2 decimal places
            result = parseFloat(result).toFixed(2);

            $(".calculator-wrap .input").val(result);
            calcInput = result.toString(); // update input for next calculation
        } catch (e) {
            $(".calculator-wrap .input").val("Error");
            calcInput = '';
        }
    }
</script>

    <script>
        let cart = {}; // To track item quantity

        $(document).on('click', '.add-to-cart', function() {
            let productId = $(this).data('id');
            let productName = $(this).data('name');
            let price = parseFloat($(this).data('price'));

            if (cart[productId]) {
                cart[productId].qty += 1;
            } else {
                cart[productId] = {
                    name: productName,
                    price: price,
                    qty: 1
                };
            }

            renderCartItems();
        });

        function renderCartItems() {
            let $tbody = $('#cart-items');
            $tbody.empty();

            let totalItems = 0;
            let totalCost = 0;

            $.each(cart, function(productId, item) {
                totalItems += item.qty;
                totalCost += item.price * item.qty;

                $tbody.append(`
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <a class="delete-icon" href="javascript:void(0);" onclick="removeFromCart('${productId}')">
                                <i class="ti ti-trash-x-filled"></i>
                            </a>
                            <h6 class="fs-13 fw-normal">${item.name}</h6>
                        </div>
                    </td>
                    <td>
                        <div class="qty-item m-0">
                            <a href="javascript:void(0);" class="dec" onclick="changeQty('${productId}', -1)">
                                <i class="ti ti-minus"></i>
                            </a>
                            <input type="text" class="form-control text-center" name="qty" value="${item.qty}" readonly>
                            <a href="javascript:void(0);" class="inc" onclick="changeQty('${productId}', 1)">
                                <i class="ti ti-plus"></i>
                            </a>
                        </div>
                    </td>
                    <td class="fs-13 fw-semibold text-end">
                        $${(item.price * item.qty).toFixed(2)}
                    </td>
                </tr>
            `);
            });

            // Update item count
            $('.badge span.text-teal').text(totalItems);
        }

        function changeQty(id, delta) {
            if (cart[id]) {
                cart[id].qty += delta;
                if (cart[id].qty <= 0) {
                    delete cart[id];
                }
                renderCartItems();
            }
        }

        function removeFromCart(id) {
            delete cart[id];
            renderCartItems();
        }
    </script>

    <script>
        $(function() {

            // Load all products (e.g., View All Brands)
            $('#view-all-brands').on('click', function() {
                $('.category-tab').removeClass('active');
                fetchProducts('all');
            });

            // Click category tab
            $(document).on('click', '.category-tab', function() {
                let categoryId = $(this).data('id');

                $('.category-tab').removeClass('active');
                $(this).addClass('active');

                fetchProducts(categoryId);
            });

            // Search product
            $('input[placeholder="Search Product"]').on('input', function() {
                let searchQuery = $(this).val().trim();
                fetchProducts('all', searchQuery); // Optional: you can limit by category too
            });

            // Fetch products function
            function fetchProducts(categoryId = 'all', search = '') {
                $.ajax({
                    url: "{{ route('pos.productsByCategory') }}",
                    method: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        category_id: categoryId,
                        search: search
                    },
                    success: function(response) {
                        let html = '';

                        response.forEach(product => {
                            let imagePath = product.product_media?.length > 0 ?
                                `/storage/${product.product_media[0].file_path}` :
                                '/default.jpg';

                            html += `
                    <div class="col-xxl-3 col-xl-4 col-md-6">
                        <div class="product-info card mb-0 add-to-cart"
                             data-id="${product.id}"
                             data-name="${product.name}"
                             data-price="${product.price}">
                            <a href="javascript:void(0);" class="pro-img">
                                <img src="${imagePath}" alt="Product">
                            </a>
                            <h6 class="cat-name">${product.category?.name ?? '-'}</h6>
                            <h6 class="product-name">${product.name}</h6>
                            <p>$${parseFloat(product.price).toFixed(2)}</p>
                        </div>
                    </div>`;
                        });

                        $('#product-list').html(html);
                    },
                    error: function() {
                        alert('Something went wrong while fetching products.');
                    }
                });
            }
        });
    </script>


    <script>
        $(document).ready(function() {
            // Existing category-tab click handler remains

            // 🔍 Product search
            $('.search-pos input').on('keyup', function() {
                let search = $(this).val();

                $.ajax({
                    url: "{{ route('pos.searchProduct') }}",
                    method: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        search: search
                    },
                    success: function(response) {
                        let html = '';
                        response.forEach(product => {
                            let imagePath = product.product_media?.length > 0 ?
                                `/storage/${product.product_media[0].file_path}` :
                                '/default.jpg';

                            html += `
                <div class="col-xxl-3 col-xl-4 col-md-6">
                    <div class="product-info card mb-0 add-to-cart"
                         data-id="${product.id}"
                         data-name="${product.name}"
                         data-price="${product.price}">
                        <a href="javascript:void(0);" class="pro-img">
                            <img src="${imagePath}" alt="Product">
                        </a>
                        <h6 class="cat-name">${product.category?.name ?? '-'}</h6>
                        <h6 class="product-name">${product.name}</h6>
                        <p>$${parseFloat(product.price).toFixed(2)}</p>
                    </div>
                </div>`;
                        });

                        $('#product-list').html(html);
                    },
                    error: function() {
                        alert('Error while searching for products.');
                    }
                });
            });
        });
    </script>


    <script>
        let shipping = 0;
        let tax = 0;
        let discount = 0;
        let discountType = 'flat'; // or 'percentage'
        let roundoff = 0.11;

        function getCartSubtotal() {
            let subtotal = 0;
            $.each(cart, function(id, item) {
                subtotal += item.qty * item.price;
            });
            return subtotal;
        }

        function calculateTotal() {
            let subtotal = getCartSubtotal();
            let round = $('#round').is(':checked') ? roundoff : 0;

            let totalDiscount = discountType === 'percentage' ?
                subtotal * (discount / 100) :
                discount;

            let total = subtotal + shipping + tax + round - totalDiscount;

            $('#subtotal-value').text(`$${subtotal.toFixed(2)}`);
            $('#discount-value-label').text(`$${totalDiscount.toFixed(2)}`);
            $('#total-payable-value').text(`$${total.toFixed(2)}`);
        }

        // Shipping
        $('#shipping-cost .btn-primary').on('click', function(e) {
            e.preventDefault();
            shipping = parseFloat($('#shipping-input').val()) || 0;
            $('#shipping-value').text(`$${shipping.toFixed(2)}`);
            $('#shipping-cost').modal('hide');
            calculateTotal();
        });

        // Tax
        $('#order-tax .btn-primary').on('click', function(e) {
            e.preventDefault();
            tax = parseFloat($('#tax-input').val()) || 0;
            $('#tax-value').text(`$${tax.toFixed(2)}`);
            $('#order-tax').modal('hide');
            calculateTotal();
        });

        // Discount
        $('#discount .btn-primary').on('click', function(e) {
            e.preventDefault();
            discount = parseFloat($('#discount-value').val()) || 0;
            discountType = $('#discount-type').val();
            $('#discount').modal('hide');
            calculateTotal();
        });

        // Roundoff toggle
        $('#round').on('change', function() {
            calculateTotal();
        });

        // Recalculate total after any cart update
        function renderCartItems() {
            let $tbody = $('#cart-items');
            $tbody.empty();

            let totalItems = 0;

            $.each(cart, function(productId, item) {
                totalItems += item.qty;

                $tbody.append(`
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <a class="delete-icon" href="javascript:void(0);" onclick="removeFromCart('${productId}')">
                                <i class="ti ti-trash-x-filled"></i>
                            </a>
                            <h6 class="fs-13 fw-normal">${item.name}</h6>
                        </div>
                    </td>
                    <td>
                        <div class="qty-item m-0">
                            <a href="javascript:void(0);" class="dec" onclick="changeQty('${productId}', -1)">
                                <i class="ti ti-minus"></i>
                            </a>
                            <input type="text" class="form-control text-center" name="qty" value="${item.qty}" readonly>
                            <a href="javascript:void(0);" class="inc" onclick="changeQty('${productId}', 1)">
                                <i class="ti ti-plus"></i>
                            </a>
                        </div>
                    </td>
                    <td class="fs-13 fw-semibold text-end">
                        $${(item.price * item.qty).toFixed(2)}
                    </td>
                </tr>
            `);
            });

            $('.badge span.text-teal').text(totalItems);
            calculateTotal(); // 🔁 Recalculate totals here
        }
    </script>
    <script>
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const currentTime = `${hours}:${minutes}:${seconds}`;
        $('#live-clock').text(currentTime);
    }

    // Update clock every second
    setInterval(updateClock, 1000);
    updateClock(); // Initial call
</script>

<script>
    $('.btn.btn-secondary').on('click', function () {
    const items = Object.entries(cart).map(([id, item]) => ({
        product_id: id,
        quantity: item.qty,
        price: item.price
    }));

    const customerId = $('.customer-info select').val();

    $.ajax({
        url: "{{ route('pos.storeSale') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            customer_id: customerId,
            items: items,
            tax: tax,
            shipping: shipping,
            discount_type: discountType,
            discount_value: discount,
            payment_method: "cash"
        },
        success: function (response) {
            Swal.fire("Success", "Sale completed!", "success");
            cart = {};
            renderCartItems();
        },
       error: function(xhr) {
    console.error(xhr.responseText); // log actual server error
    Swal.fire("Error", "Could not save sale.", "error");
}
    });
});
</script>

    <!-- jQuery -->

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

</body>


</html>
