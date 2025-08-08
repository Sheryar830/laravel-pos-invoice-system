@extends('layouts.app')
@section('content')
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4 class="fw-bold">Customers</h4>
                <h6>Manage your customers</h6>
            </div>
        </div>
        <ul class="table-top-head">

            <li>
                <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
            </li>
            <li>
                <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                        class="ti ti-chevron-up"></i></a>
            </li>
        </ul>
        <div class="page-btn">
            <a href="#" class="btn btn-primary text-white" data-bs-toggle="modal" data-bs-target="#add-customer"><i
                    class="ti ti-circle-plus me-1"></i>Add Customer</a>
        </div>
    </div>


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
                    <ul class="dropdown-menu dropdown-menu-end p-3">
                        <li><a href="javascript:void(0);" class="dropdown-item rounded-1">Active</a></li>
                        <li><a href="javascript:void(0);" class="dropdown-item rounded-1">Inactive</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                @if ($errors->any())
                    <div class="alert alert-danger mx-3 mt-3">
                        <strong>Whoops!</strong> Please fix the following errors:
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
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Country</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td>{{ $customer->first_name }} {{ $customer->last_name }}</td>
                                <td>{{ $customer->email }}</td>
                                <td>{{ $customer->phone }}</td>
                                <td>{{ $customer->city }}</td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-warning me-1" data-bs-toggle="modal"
                                        data-bs-target="#editCustomerModal{{ $customer->id }}">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <form action="{{ route('Customer.delete', $customer->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Are you sure?')"
                                            class="btn btn-sm btn-danger">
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



    <!-- Add Customer -->
    <div class="modal fade" id="add-customer">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Customer</h4>
                    </div>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('Customer.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="new-employee-field">
                            <div class="profile-pic-upload">
                                <div class="profile-pic">
                                    <span><i data-feather="plus-circle" class="plus-down-add"></i> Add Image</span>
                                </div>
                                <div class="mb-3">
                                    <div class="image-upload mb-0">
                                        <input type="file" name="img">
                                        <div class="image-uploads">
                                            <h4>Upload Image</h4>
                                        </div>
                                    </div>
                                    <p class="mt-2">JPEG, PNG up to 2 MB</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">First Name<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="first_name"
                                    value="{{ old('first_name') }}">
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Last Name<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="last_name"
                                    value="{{ old('last_name') }}">
                            </div>
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Email<span class="text-danger ms-1">*</span></label>
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}">
                            </div>
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Phone<span class="text-danger ms-1">*</span></label>
                                <input type="tel" class="form-control" name="phone" value="{{ old('phone') }}">
                            </div>
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Address<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="address" value="{{ old('address') }}">
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">City<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="city" value="{{ old('city') }}">
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">State<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="state" value="{{ old('state') }}">
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Country<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="country" value="{{ old('country') }}">
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Postal Code<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="postal_code"
                                    value="{{ old('postal_code') }}">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Customer</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- /Add Customer -->

   <!-- Edit Customer Modal -->
<div class="modal fade" id="editCustomerModal{{ $customer->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Customer</h4>
                </div>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('Customer.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="new-employee-field">
                        <div class="profile-pic-upload">
                            <div class="profile-pic">
                                <span><i data-feather="plus-circle" class="plus-down-add"></i> Change Image</span>
                            </div>
                            <div class="mb-3">
                                <div class="image-upload mb-0">
                                    <input type="file" name="img">
                                    <div class="image-uploads">
                                        <h4>Upload Image</h4>
                                    </div>
                                </div>
                                <p class="mt-2">JPEG, PNG up to 2 MB</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">First Name<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="first_name" value="{{ $customer->first_name }}">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Last Name<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="last_name" value="{{ $customer->last_name }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Email<span class="text-danger ms-1">*</span></label>
                            <input type="email" class="form-control" name="email" value="{{ $customer->email }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Phone<span class="text-danger ms-1">*</span></label>
                            <input type="tel" class="form-control" name="phone" value="{{ $customer->phone }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Address<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="address" value="{{ $customer->address }}">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">City<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="city" value="{{ $customer->city }}">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">State<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="state" value="{{ $customer->state }}">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Country<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="country" value="{{ $customer->country }}">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Postal Code<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="postal_code" value="{{ $customer->postal_code }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /Edit Customer Modal -->
   
@endsection
