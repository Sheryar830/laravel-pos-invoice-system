@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4 class="fw-bold">Brands</h4>
                <h6>Manage your categories</h6>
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
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-brand"><i
                    class="ti ti-circle-plus me-1"></i>Add Brand</a>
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
                <table class="table table-vcenter card-table">
                    <thead>
                       
                            <tr>
                                <th>Brand</th>
                                <th>Created Date</th>
                                <th>Status</th>

                                <th class="text-end">Actions</th>
                            </tr>
                    </thead>
                    <tbody>
                         @foreach ($brands as $brand)
                        <tr>
                            <td>
                               <img src="{{ asset('storage/' . $brand->img) }}" width="40" height="40" class="me-2 rounded-circle" alt="Brand Image">

                                {{ $brand->name }}
                            </td>
                            <td>{{ $brand->created_at->format('Y-m-d') }}</td>
                            <td>
                                <span class="badge {{ $brand->status ? 'bg-success' : 'bg-danger' }}">
                                    {{ $brand->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-warning me-1"
                                    onclick="openEditModal({{ $brand }})" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </button>
                                <form id="delete-form-{{ $brand->id }}" action="{{ route('brand.delete', $brand->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $brand->id }})" title="Delete">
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

    <!-- Add Brand -->
    <div class="modal fade" id="add-brand">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Brand</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
              <form action="{{ route('brand.store') }}" method="POST" class="modal-content" enctype="multipart/form-data">
                            @csrf
                    <div class="modal-body new-employee-field">
                        <div class="profile-pic-upload mb-3">
                            <div class="profile-pic brand-pic">
                                <span><i data-feather="plus-circle" class="plus-down-add"></i> Add Image</span>
                            </div>
                            <div>
                                <div class="image-upload mb-0">
                                    <input type="file" name="img">
                                    <div class="image-uploads">
                                        <h4>Upload Image</h4>
                                    </div>
                                </div>
                                <p class="mt-2">JPEG, PNG up to 2 MB</p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Brand<span class="text-danger ms-1">*</span></label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        <div class="mb-0">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status</span>
                                <input type="checkbox"  name="status"  id="user2" class="check" checked="">
                                <label for="user2" class="checktoggle"></label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Brand</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Add Brand -->

    <!-- Edit Brand -->
<div class="modal fade" id="edit-brand">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Brand</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Update form -->
            <form id="editBrandForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body new-employee-field">
                    <div class="profile-pic-upload mb-3">
                        <div class="profile-pic brand-pic">
                            <span id="edit-preview"><img src="" alt="Img" width="40" height="40"></span>
                        </div>
                        <div class="image-upload mb-0">
                            <input type="file" name="img">
                            <div class="image-uploads">
                                <h4>Change Image</h4>
                            </div>
                        </div>
                        <p class="mt-2">JPEG, PNG up to 2 MB</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Brand<span class="text-danger ms-1">*</span></label>
                        <input type="text" name="name" class="form-control" id="edit-name">
                    </div>
                    <div class="mb-0">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" name="status" id="edit-status" class="check">
                            <label for="edit-status" class="checktoggle"></label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>

        </div>
    </div>
</div>



    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This category will be deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }

        function openEditModal(brand) {
    const form = document.getElementById('editBrandForm');
    form.action = `/brands/update/${brand.id}`;

    document.getElementById('edit-name').value = brand.name;
    document.getElementById('edit-status').checked = brand.status == 1;

    // Optional: preview current image
    const preview = document.getElementById('edit-preview').querySelector('img');
    preview.src = `/storage/${brand.img}`;

    const modal = new bootstrap.Modal(document.getElementById('edit-brand'));
    modal.show();
}

    </script>
@endsection
