@extends('layouts.app')
@section('content')

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-2">
        <div class="mb-3">
            @if (auth()->check())
                @if (auth()->user()->role == 1)
                    <h1 class="mb-1">Welcome, Admin</h1>
                @else
                    <h1 class="mb-1">Welcome, {{ auth()->user()->name }}</h1>
                @endif
            @endif

        </div>
        <div class="input-icon-start position-relative mb-3">
            <span class="input-icon-addon fs-16 text-gray-9">
                <i class="ti ti-calendar"></i>
            </span>
            <input type="text" class="form-control date-range bookingrange" placeholder="Search Product">
        </div>
    </div>



    <div class="row">
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="card bg-primary sale-widget flex-fill">
                <div class="card-body d-flex align-items-center">
                    <span class="sale-icon bg-white text-primary">
                        <i class="ti ti-file-text fs-24"></i>
                    </span>
                    <div class="ms-2">
                        <p class="text-white mb-1">Total Invoices</p>
                        <div class="d-inline-flex align-items-center flex-wrap gap-2">
                            <h4 class="text-white total-invoices">0</h4>
                            <span class="badge badge-soft-primary"><i class="ti ti-arrow-up me-1"></i>+22%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="card bg-secondary sale-widget flex-fill">
                <div class="card-body d-flex align-items-center">
                    <span class="sale-icon bg-white text-secondary">
                        <i class="ti ti-repeat fs-24"></i>
                    </span>
                    <div class="ms-2">
                        <p class="text-white mb-1">Pending Invoices</p>
                        <div class="d-inline-flex align-items-center flex-wrap gap-2">
                            <h4 class="text-white pending-invoices">0</h4>
                            <span class="badge badge-soft-danger"><i class="ti ti-arrow-down me-1"></i>-22%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="card bg-teal sale-widget flex-fill">
                <div class="card-body d-flex align-items-center">
                    <span class="sale-icon bg-white text-teal">
                        <i class="ti ti-gift fs-24"></i>
                    </span>
                    <div class="ms-2">
                        <p class="text-white mb-1">Paid Invoices</p>
                        <div class="d-inline-flex align-items-center flex-wrap gap-2">
                            <h4 class="text-white paid-invoices">0</h4>
                            <span class="badge badge-soft-success"><i class="ti ti-arrow-up me-1"></i>+22%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="card bg-info sale-widget flex-fill">
                <div class="card-body d-flex align-items-center">
                    <span class="sale-icon bg-white text-info">
                        <i class="ti ti-brand-pocket fs-24"></i>
                    </span>
                    <div class="ms-2">
                        <p class="text-white mb-1">Total Sale</p>
                        <div class="d-inline-flex align-items-center flex-wrap gap-2">
                            <h4 class="text-white total-sales">$0.00</h4>
                            <span class="badge badge-soft-success"><i class="ti ti-arrow-up me-1"></i>+22%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div class="row">

        <!-- Sales & Purchase -->
        <div class="col-xxl-8 col-xl-7 col-sm-12 col-12 d-flex">
            <div class="card flex-fill">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-inline-flex align-items-center">
                        <span class="title-icon bg-soft-primary fs-16 me-2"><i class="ti ti-shopping-cart"></i></span>
                        <h5 class="card-title mb-0">Sales & Purchase</h5>
                    </div>
                    <ul class="nav btn-group custom-btn-group">
                        <a class="btn btn-outline-light" href="javascript:void(0);">1D</a>
                        <a class="btn btn-outline-light" href="javascript:void(0);">1W</a>
                        <a class="btn btn-outline-light" href="javascript:void(0);">1M</a>
                        <a class="btn btn-outline-light" href="javascript:void(0);">3M</a>
                        <a class="btn btn-outline-light" href="javascript:void(0);">6M</a>
                        <a class="btn btn-outline-light active" href="javascript:void(0);">1Y</a>
                    </ul>
                </div>
                <div class="card-body pb-0">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="border p-2 br-8">
                                <p class="d-inline-flex align-items-center mb-1"><i
                                        class="ti ti-circle-filled fs-8 text-primary-300 me-1"></i>Total Purchase</p>
                                <h4>3K</h4>
                            </div>
                            <div class="border p-2 br-8">
                                <p class="d-inline-flex align-items-center mb-1"><i
                                        class="ti ti-circle-filled fs-8 text-primary me-1"></i>Total Sales</p>
                                <h4>1K</h4>
                            </div>
                        </div>
                        <div id="sales-daychart"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Sales & Purchase -->

        <!-- Top Selling Products -->
        <div class="col-xxl-4 col-xl-5 d-flex">
            <div class="card flex-fill">
                <div class="card-header">
                    <div class="d-inline-flex align-items-center">
                        <span class="title-icon bg-soft-info fs-16 me-2"><i class="ti ti-info-circle"></i></span>
                        <h5 class="card-title mb-0">Overall Information</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="info-item border bg-light p-3 text-center">
                                <div class="mb-2 text-info fs-24">
                                    <i class="ti ti-user-check"></i>
                                </div>
                                <p class="mb-1">Invoices</p>
                                <h5 class="overall-invoices">0</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-item border bg-light p-3 text-center">
                                <div class="mb-2 text-orange fs-24">
                                    <i class="ti ti-users"></i>
                                </div>
                                <p class="mb-1">Customer</p>
                                <h5 class="overall-customers">0</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-item border bg-light p-3 text-center">
                                <div class="mb-2 text-teal fs-24">
                                    <i class="ti ti-shopping-cart"></i>
                                </div>
                                <p class="mb-1">Orders</p>
                                <h5 class="overall-orders">0</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer pb-sm-0">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <h5>Customers Overview</h5>
                        <div class="dropdown dropdown-wraper">
                            <a href="javascript:void(0);" class="dropdown-toggle btn btn-sm btn-white"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-calendar me-1"></i>Today
                            </a>
                            <ul class="dropdown-menu p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Today</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Weekly</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Monthly</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-sm-5">
                            <div id="customer-chart"></div>
                        </div>
                        <div class="col-sm-7">
                            <div class="row gx-0">
                                <div class="col-sm-6">
                                    <div class="text-center border-end">
                                        <h2 class="mb-1">5.5K</h2>
                                        <p class="text-orange mb-2">First Time</p>
                                        <span class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                class="ti ti-arrow-up-left me-1"></i>25%</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="text-center">
                                        <h2 class="mb-1">3.5K</h2>
                                        <p class="text-teal mb-2">Return</p>
                                        <span class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                class="ti ti-arrow-up-left me-1"></i>21%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">

        <!-- Top Selling Products -->
        <div class="col-xxl-4 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-inline-flex align-items-center">
                        <span class="title-icon bg-soft-pink fs-16 me-2"><i class="ti ti-box"></i></span>
                        <h5 class="card-title mb-0">Top Selling Products</h5>
                    </div>
                </div>
                <div class="card-body sell-product top-products-container">
                    <!-- AJAX will inject here -->
                </div>
            </div>
        </div>

        <!-- /Top Selling Products -->

        <!-- Low Stock Products -->
        <div class="col-xxl-4 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-inline-flex align-items-center">
                        <span class="title-icon bg-soft-danger fs-16 me-2"><i class="ti ti-alert-triangle"></i></span>
                        <h5 class="card-title mb-0">Low Stock Products</h5>
                    </div>
                    <a href="{{ route('Stock.list') }}" class="fs-13 fw-medium text-decoration-underline">View All</a>
                </div>
                <div class="card-body low-stock-container">
                    <!-- Injected via AJAX -->
                </div>
            </div>
        </div>

        <!-- /Low Stock Products -->

        <!-- Recent Sales -->
        <div class="col-xxl-4 col-md-12 d-flex">
            <div class="card flex-fill">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-inline-flex align-items-center">
                        <span class="title-icon bg-soft-pink fs-16 me-2"><i class="ti ti-box"></i></span>
                        <h5 class="card-title mb-0">Recent Sales</h5>
                    </div>
                    <div class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle btn btn-sm btn-white"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-calendar me-1"></i>Weekly
                        </a>
                        <ul class="dropdown-menu p-3">
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item">Today</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item">Weekly</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item">Monthly</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body recent-sales-container">
                    <!-- Filled by AJAX -->
                </div>
            </div>
        </div>
        <!-- /Recent Sales -->

    </div>



  
    

    @push('scripts')
        {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
        <script>
            $(document).ready(function() {
                $.ajax({
                    url: "{{ route('dashboard.stats') }}",
                    type: "GET",
                    success: function(data) {
                        // First 4 cards
                        $('.total-invoices').text(data.totalInvoices);
                        $('.pending-invoices').text(data.pendingInvoices);
                        $('.paid-invoices').text(data.paidInvoices);
                        $('.total-sales').text('$' + parseFloat(data.totalSales).toFixed(2));

                        // Overall Information
                        $('.overall-invoices').text(data.invoiceCount);
                        $('.overall-customers').text(data.customerCount);
                        $('.overall-orders').text(data.orderCount);

                        // ✅ Top Selling Products
                        let topProductsHtml = '';
                        if (data.topProducts.length > 0) {
                            data.topProducts.forEach(product => {
                                let imageUrl = product.file_path ?
                                    `/${product.file_path}` :
                                    'assets/img/products/default.jpg';
                                topProductsHtml += `
                        <div class="d-flex align-items-center justify-content-between border-bottom">
                            <div class="d-flex align-items-center">
                               
								
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">${product.product_name}</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p>$${parseFloat(product.total_sales).toFixed(2)}</p>
                                        <p>${product.total_quantity}+ Sales</p>
                                    </div>
                                </div>
                            </div>
                            <span class="badge bg-outline-success badge-xs d-inline-flex align-items-center">
                                <i class="ti ti-arrow-up-left me-1"></i>25%
                            </span>
                        </div>
                    `;
                            });
                        } else {
                            topProductsHtml = `<p class="text-muted">No sales data available</p>`;
                        }
                        $('.top-products-container').html(topProductsHtml);

                        // ✅ Low Stock Products
                        let lowStockHtml = '';
                        if (data.lowStockProducts.length > 0) {
                            data.lowStockProducts.forEach(product => {
                                let imageUrl = product.file_path ?
                                    `/${product.file_path}` :
                                    'assets/img/products/default.jpg';
                                lowStockHtml += `
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">
                                    <img src="${imageUrl}" alt="${product.product_name}" style="object-fit:cover;width:50px;height:50px;">
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">${product.product_name}</a></h6>
                                    <p class="fs-13">ID : #${product.product_id}</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="fs-13 mb-1">Instock</p>
                                <h6 class="text-orange fw-medium">${product.quantity}</h6>
                            </div>
                        </div>
                    `;
                            });
                        } else {
                            lowStockHtml = `<p class="text-muted">No low stock products</p>`;
                        }
                        $('.low-stock-container').html(lowStockHtml);

                        let recentHtml = '';
                        if (data.recentSales && data.recentSales.length) {
                            data.recentSales.forEach(item => {
                                recentHtml += `
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="ms-0">
                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">${item.product_name}</a></h6>
                    <div class="d-flex align-items-center item-list">
                        <p>Product</p>
                        <p class="text-gray-9">$${parseFloat(item.total).toFixed(2)}</p>
                    </div>
                </div>
                <div class="text-end">
                    <p class="fs-13 mb-1">${item.date_text}</p>
                    <span class="badge ${item.badge_class} badge-xs d-inline-flex align-items-center">
                        <i class="ti ti-circle-filled fs-5 me-1"></i>${item.badge_text}
                    </span>
                </div>
            </div>
        `;
                            });
                        } else {
                            recentHtml = `<p class="text-muted">No recent sales</p>`;
                        }
                        $('.recent-sales-container').html(recentHtml);
                    }
                });
            });
        </script>
    @endpush

@endsection
