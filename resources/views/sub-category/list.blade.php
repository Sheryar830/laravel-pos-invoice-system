@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4 class="fw-bold">Sub Category</h4>
            <h6>Manage your sub categories</h6>
        </div>
    </div>
    <ul class="table-top-head">
        <li>
            <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
        </li>
        <li>
            <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse"><i class="ti ti-chevron-up"></i></a>
        </li>
    </ul>
    <div class="page-btn">
        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubCategory"><i
                class="ti ti-circle-plus me-1"></i>Add Sub Category</a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
        <div class="search-set">
            <div class="search-input">
                <span class="btn-searchset"><i class="ti ti-search fs-14 feather-search"></i></span>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-vcenter card-table">
                <thead>
                    <tr>
                        <th>Sub Category</th>
                        <th>Category</th>
                        <th>Slug</th>
                        <th>Created</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subcategories as $sub)
                    <tr>
                        <td>{{ $sub->name }}</td>
                        <td>{{ $sub->category->name ?? '-' }}</td>
                        <td>{{ $sub->slug }}</td>
                        <td>{{ $sub->created_at->format('d M, Y') }}</td>
                        <td>
                            <span class="badge {{ $sub->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $sub->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="#" class="btn btn-sm btn-info me-1" title="View"><i class="ti ti-eye"></i></a>
                            <button type="button" class="btn btn-sm btn-warning me-1" title="Edit"
                                onclick="openEditModal({{ $sub }})">
                                <i class="ti ti-edit"></i>
                            </button>
                            <form id="delete-form-{{ $sub->id }}" action="{{ route('sub-category.destroy', $sub->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $sub->id }})">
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

<!-- Add Modal -->
<div class="modal fade" id="addSubCategory">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('sub-category.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h4>Add Sub Category</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>
                        @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sub Category Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" required>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="status" id="status" checked>
                    <label class="form-check-label" for="status">Status</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Sub Category</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editSubCategoryModal">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="editSubCategoryForm" class="modal-content">
            @csrf
            <div class="modal-header">
                <h4>Edit Sub Category</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" id="edit-category" class="form-select" required>
                        @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sub Category Name</label>
                    <input type="text" name="name" id="edit-name" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" id="edit-slug" class="form-control">
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="status" id="edit-status">
                    <label class="form-check-label" for="edit-status">Status</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Sub Category</button>
            </div>
        </form>
    </div>
</div>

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
            text: 'This sub category will be deleted!',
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

    function openEditModal(sub) {
        const form = document.getElementById('editSubCategoryForm');
        form.action = `/sub-category/update/${sub.id}`;
        document.getElementById('edit-name').value = sub.name;
        document.getElementById('edit-slug').value = sub.slug;
        document.getElementById('edit-category').value = sub.category_id;
        document.getElementById('edit-status').checked = sub.status === 1;

        const modal = new bootstrap.Modal(document.getElementById('editSubCategoryModal'));
        modal.show();
    }
</script>
@endsection
