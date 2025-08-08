@extends('layouts.app')
@section('content')
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4>Warehouses</h4>
                <h6>Manage your warehouses</h6>
            </div>
        </div>
        <ul class="table-top-head">

            <li class="me-2">
                <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
            </li>
            <li class="me-2">
                <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                        class="ti ti-chevron-up"></i></a>
            </li>
        </ul>
        <div class="page-btn">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-warehouse"><i
                    class="ti ti-circle-plus me-1"></i>Add Warehouse</a>
        </div>
    </div>
    <!-- /product list -->
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
            <div class="search-set">
                <div class="search-input">
                    <span class="btn-searchset"><i class="ti ti-search fs-14 feather-search"></i></span>
                </div>
            </div>
            <div class="d-flex table-dropdown my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                <div class="dropdown">
                    <a href="javascript:void(0);"
                        class="dropdown-toggle btn btn-white btn-md d-inline-flex align-items-center"
                        data-bs-toggle="dropdown">
                        Status
                    </a>
                    <ul class="dropdown-menu  dropdown-menu-end p-3">
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item rounded-1">Active</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item rounded-1">Inactive</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                @if ($errors->any())
                    <div class="alert alert-danger mx-3 mt-3">
                        <strong>Whoops!</strong> There were some problems with your input:
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success mx-3 mt-3">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger mx-3 mt-3">
                        {{ session('error') }}
                    </div>
                @endif

                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Warehouse</th>
                            <th>Contact Person</th>
                            <th>Phone</th>
                            <th>Total Products</th>
                            <th>Stock</th>
                            <th>Qty</th>
                            <th>status</th>
                            <th>Created at</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($warehouses as $warehouse)
                            <tr>
                                <td>{{ $warehouse->name }}</td>
                                <td>{{ $warehouse->contact_person }}</td>
                                <td>{{ $warehouse->phone }}</td>
                                <td>{{ $warehouse->total_products }}</td>
                                <td>{{ $warehouse->total_stock }}</td>
                                <td>{{ $warehouse->total_qty }}</td>
                                <td>
                                    @if ($warehouse->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $warehouse->created_by ?? '-' }}</td>
                                <td class="text-end">
                                    <a href="#" class="btn btn-sm btn-info me-1" title="View"><i
                                            class="ti ti-eye"></i></a>
                                    <a href="#" class="btn btn-sm btn-warning me-1" title="Edit"
                                        data-bs-toggle="modal" data-bs-target="#editWarehouseModal{{ $warehouse->id }}">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <form action="{{ route('warehouses.destroy', $warehouse->id) }}" method="POST"
                                        style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>



    <!-- Edit Warehouse -->
    <!-- Edit Warehouse Modal -->
    <div class="modal fade" id="editWarehouseModal{{ $warehouse->id }}">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('warehouses.update', $warehouse->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h4>Edit Warehouse</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row">
                        <div class="col-lg-12 mb-2">
                            <label class="form-label">Warehouse</label>
                            <input type="text" class="form-control" name="name" value="{{ $warehouse->name }}"
                                required>
                        </div>
                        <div class="col-lg-12 mb-2">
                            <label class="form-label">Contact Person</label>
                            <input type="text" class="form-control" name="contact_person"
                                value="{{ $warehouse->contact_person }}">
                        </div>
                        <div class="col-lg-12 mb-2">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" value="{{ $warehouse->phone }}">
                        </div>
                        <div class="col-lg-12 mb-2">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="{{ $warehouse->email }}">
                        </div>
                        <div class="col-lg-12 mb-2">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address"
                                value="{{ $warehouse->address }}">
                        </div>
                        <!-- Add more fields as needed -->
                        <div class="col-lg-12">
                            <div class="form-check form-switch">
                                <input type="checkbox" class="form-check-input" id="status{{ $warehouse->id }}"
                                    name="status" value="1" {{ $warehouse->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="status{{ $warehouse->id }}">Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>




    <!-- Add Warehouse -->
    <div class="modal fade" id="add-warehouse">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Warehouse</h4>
                    </div>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('warehouses.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Warehouse <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Contact Person</label>
                                    <input type="text" class="form-control" name="contact_person">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Phone(Work)</label>
                                    <input type="text" class="form-control" name="phone_work">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" name="address">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-10 col-10">
                                <div class="mb-3">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" name="city">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-10 col-10">
                                <div class="mb-3">
                                    <label class="form-label">State</label>
                                    <input type="text" class="form-control" name="state">
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-10 col-10">
                                <div class="mb-3">
                                    <label class="form-label">Country</label>
                                    <input type="text" class="form-control" name="country">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Postal Code</label>
                                    <input type="text" class="form-control" name="postal_code">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-0">
                                    <div
                                        class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                        <span class="status-label">Status</span>
                                        <input type="checkbox" id="users5" class="check" name="status"
                                            value="1" checked>
                                        <label for="users5" class="checktoggle mb-0"></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Warehouse</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- /Add Warehouse -->


    <!-- /Edit Warehouse -->

    <!-- Delete Modal -->
    <div class="modal fade" id="delete-modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-5">
                <div class="modal-body text-center p-0">
                    <span class="rounded-circle d-inline-flex p-2 bg-danger-transparent mb-2"><i
                            class="ti ti-trash fs-24 text-danger"></i></span>
                    <h4 class="fs-20 text-gray-9 fw-bold mb-2 mt-1">Delete Warehouse</h4>
                    <p class="text-gray-6 mb-0 fs-16">Are you sure you want to delete warehouse?</p>
                    <div class="d-flex justify-content-center mt-3">
                        <a class="btn me-2 btn-secondary fs-13 fw-medium p-2 px-3 shadow-none"
                            data-bs-dismiss="modal">Cancel</a>
                        <a href="warehouse.html" class="btn btn-primary fs-13 fw-medium p-2 px-3">Yes Delete</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
