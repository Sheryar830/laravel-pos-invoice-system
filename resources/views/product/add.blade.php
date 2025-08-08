@extends('layouts.app')
@section('content')
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4 class="fw-bold">Create Product</h4>
                <h6>Create new product</h6>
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
        <div class="page-btn mt-0">
            <a href="" class="btn btn-secondary">
                <i data-feather="arrow-left" class="me-2"></i>Back to Product
            </a>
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

    <form action="{{ route('product.store') }}" method="POST" class="add-product-form" enctype="multipart/form-data">
        @csrf
        <div class="add-product">
            <div class="accordion-item border mb-4">
                <h2 class="accordion-header" id="headingSpacingOne">
                    <button class="accordion-button bg-white" type="button" data-bs-toggle="collapse"
                        data-bs-target="#SpacingOne" aria-expanded="true" aria-controls="SpacingOne">
                        <i data-feather="info" class="text-primary me-2"></i> Product Information
                    </button>
                </h2>
                <div id="SpacingOne" class="accordion-collapse collapse show" aria-labelledby="headingSpacingOne">
                    <div class="accordion-body border-top">
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <label class="form-label">Warehouse <span class="text-danger">*</span></label>
                                <select class="form-control select" name="warehouse_id" required>
                                    <option value="">Select</option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}"
                                            {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                            {{ $warehouse->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('warehouse_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label">Slug <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="slug" required>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label">SKU <span class="text-danger">*</span></label>
                                <div class="d-flex">
                                    <input type="text" class="form-control" name="sku" required>
                                    <button type="button" class="btn btn-primary">Generate</button>
                                </div>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label">Selling Type <span class="text-danger">*</span></label>
                                <select class="form-control select" name="selling_type" required>
                                    <option value="">Select</option>
                                    <option value="Online">Online</option>
                                    <option value="POS">POS</option>
                                </select>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <div class="d-flex align-items-center">
                                    <select class="form-control me-2 select" name="category_id" required>
                                        <option value="">Select</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#add-product-category">
                                        <i data-feather="plus-circle"></i>
                                    </a>
                                </div>
                                @error('category_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label">Sub Category <span class="text-danger">*</span></label>
                                <select class="form-control select" name="sub_category_id">
                                    <option value="">Select</option>
                                    @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}"
                                            {{ old('sub_category_id') == $subcategory->id ? 'selected' : '' }}>
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sub_category_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label">Brand <span class="text-danger">*</span></label>
                                <select class="form-control select" name="brand_id" required>
                                    <option value="">Select</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}"
                                            {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label">Unit <span class="text-danger">*</span></label>
                                <select class="form-control select" name="unit_id" required>
                                    <option value="">Select</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}"
                                            {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                            {{ $unit->name }} ({{ $unit->short_name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('unit_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label">Barcode Symbology <span class="text-danger">*</span></label>
                                <select class="form-control select" name="barcode_symbology" required>
                                    <option value="">Select</option>
                                    <option value="Code 128">Code 128</option>
                                    <option value="UPC-A">UPC-A</option>
                                </select>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label">Item Barcode <span class="text-danger">*</span></label>
                                <div class="d-flex">
                                    <input type="text" class="form-control" name="item_barcode" required>
                                    <button type="button" class="btn btn-primary">Generate</button>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" maxlength="300"></textarea>
                                <small class="text-muted">Max 60 words</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item border mb-4">
                <h2 class="accordion-header" id="headingSpacingTwo">
                    <div class="accordion-button collapsed bg-white" data-bs-toggle="collapse"
                        data-bs-target="#SpacingTwo" aria-expanded="true" aria-controls="SpacingTwo">
                        <div class="d-flex align-items-center justify-content-between flex-fill">
                            <h5 class="d-flex align-items-center"><i data-feather="life-buoy"
                                    class="text-primary me-2"></i><span>Pricing & Stocks</span></h5>
                        </div>
                    </div>
                </h2>
                <div id="SpacingTwo" class="accordion-collapse collapse show" aria-labelledby="headingSpacingTwo">
                    <div class="accordion-body border-top">
                        <div class="mb-3s">
                            <label class="form-label">Product Type<span class="text-danger ms-1">*</span></label>
                            <div class="single-pill-product mb-3">
                                <ul class="nav nav-pills" id="pills-tab1" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <span class="custom_radio me-4 mb-0 active" id="pills-home-tab"
                                            data-bs-toggle="pill" data-bs-target="#pills-home" role="tab"
                                            aria-controls="pills-home" aria-selected="true">
                                            <input type="radio" class="form-control" name="payment">
                                            <span class="checkmark"></span> Single Product</span>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <span class="custom_radio me-2 mb-0" id="pills-profile-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-profile" role="tab" aria-controls="pills-profile"
                                            aria-selected="false">
                                            <input type="radio" class="form-control" name="sign">
                                            <span class="checkmark"></span> Variable Product</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                aria-labelledby="pills-home-tab">
                                <div class="single-product">
                                    <div class="row">
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Quantity<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="number" class="form-control" name="quantity">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Price<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="number" class="form-control" name="price" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Tax Type<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select class="select">
                                                    <option>Select</option>
                                                    <option>Exclusive</option>
                                                    <option>Inclusive</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Tax<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select class="form-control select" name="tax_id">
                                                    <option value="">Select</option>
                                                    @foreach ($taxes as $tax)
                                                        <option value="{{ $tax->id }}"
                                                            {{ old('tax_id') == $tax->id ? 'selected' : '' }}>
                                                            {{ $tax->name }} ({{ $tax->rate }}%)
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Discount Type<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select class="form-control select" name="discount_type">
                                                    <option value="">Select</option>
                                                    <option value="percentage">Percentage</option>
                                                    <option value="fixed">Fixed</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Discount Value<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" name="discount_value" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6 col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Quantity Alert<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                aria-labelledby="pills-profile-tab">
                                <div class="row select-color-add">
                                    <div class="col-lg-6 col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Variant Attribute <span
                                                    class="text-danger ms-1">*</span></label>
                                            <div class="row">
                                                <div class="col-lg-10 col-sm-10 col-10">
                                                    <select class="form-control variant-select select-option"
                                                        id="colorSelect">
                                                        <option>Choose</option>
                                                        <option>Color</option>
                                                        <option value="red">Red</option>
                                                        <option value="black">Black</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-2 col-sm-2 col-2 ps-0">
                                                    <div class="add-icon tab">
                                                        <a class="btn btn-filter" data-bs-toggle="modal"
                                                            data-bs-target="#add-product-category"><i
                                                                class="feather feather-plus-circle"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="selected-hide-color" id="input-show">
                                            <label class="form-label">Variant Attribute <span
                                                    class="text-danger ms-1">*</span></label>
                                            <div class="row align-items-center">
                                                <div class="col-lg-10 col-sm-10 col-10">
                                                    <div class="mb-3">
                                                        <input class="input-tags form-control" id="inputBox"
                                                            type="text" data-role="tagsinput" name="specialist"
                                                            value="red, black">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-sm-2 col-2 ps-0">
                                                    <div class="mb-3 ">
                                                        <a href="javascript:void(0);" class="remove-color"><i
                                                                class="far fa-trash-alt"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-body-table border" id="variant-table">
                                    <div class="table-responsive">
                                        <table class="table border">
                                            <thead>
                                                <tr>
                                                    <th>Variantion</th>
                                                    <th>Variant Value</th>
                                                    <th>SKU</th>
                                                    <th>Quantity</th>
                                                    <th>Price</th>
                                                    <th class="no-sort"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="add-product">
                                                            <input type="text" class="form-control" value="color">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="add-product">
                                                            <input type="text" class="form-control" value="red">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="add-product">
                                                            <input type="text" class="form-control" value="1234">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="product-quantity">
                                                            <span class="quantity-btn"><i data-feather="minus-circle"
                                                                    class="feather-search"></i></span>
                                                            <input type="text" class="quntity-input form-control"
                                                                value="2">
                                                            <span class="quantity-btn">+<i data-feather="plus-circle"
                                                                    class="plus-circle"></i></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="add-product">
                                                            <input type="text" class="form-control" value="50000">
                                                        </div>
                                                    </td>
                                                    <td class="action-table-data">
                                                        <div class="edit-delete-action">
                                                            <div class="input-block add-lists">
                                                                <label class="checkboxs">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                </label>
                                                            </div>
                                                            <a class="me-2 p-2" href="javascript:void(0);"
                                                                data-bs-toggle="modal" data-bs-target="#add-variation">
                                                                <i data-feather="plus" class="feather-edit"></i>
                                                            </a>
                                                            <a data-bs-toggle="modal" data-bs-target="#delete-modal"
                                                                class="p-2" href="javascript:void(0);">
                                                                <i data-feather="trash-2" class="feather-trash-2"></i>
                                                            </a>
                                                        </div>

                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="add-product">
                                                            <input type="text" class="form-control" value="color">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="add-product">
                                                            <input type="text" class="form-control" value="black">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="add-product">
                                                            <input type="text" class="form-control" value="2345">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="product-quantity">
                                                            <span class="quantity-btn"><i data-feather="minus-circle"
                                                                    class="feather-search"></i></span>
                                                            <input type="text" class="quntity-input form-control"
                                                                value="3">
                                                            <span class="quantity-btn">+<i data-feather="plus-circle"
                                                                    class="plus-circle"></i></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="add-product">
                                                            <input type="text" class="form-control" value="50000">
                                                        </div>
                                                    </td>
                                                    <td class="action-table-data">
                                                        <div class="edit-delete-action">
                                                            <div class="input-block add-lists">
                                                                <label class="checkboxs">
                                                                    <input type="checkbox" checked>
                                                                    <span class="checkmarks"></span>
                                                                </label>
                                                            </div>
                                                            <a class="me-2 p-2" href="#" data-bs-toggle="modal"
                                                                data-bs-target="#add-variation">
                                                                <i data-feather="plus" class="feather-edit"></i>
                                                            </a>
                                                            <a data-bs-toggle="modal" data-bs-target="#delete-modal"
                                                                class="p-2" href="javascript:void(0);">
                                                                <i data-feather="trash-2" class="feather-trash-2"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="accordion-item border mb-4">
                <h2 class="accordion-header" id="headingSpacingThree">
                    <div class="accordion-button collapsed bg-white" data-bs-toggle="collapse"
                        data-bs-target="#SpacingThree" aria-expanded="true" aria-controls="SpacingThree">
                        <div class="d-flex align-items-center justify-content-between flex-fill">
                            <h5 class="d-flex align-items-center">
                                <i data-feather="image" class="text-primary me-2"></i>
                                <span>Images</span>
                            </h5>
                        </div>
                    </div>
                </h2>
                <div id="SpacingThree" class="accordion-collapse collapse show" aria-labelledby="headingSpacingThree">
                    <div class="accordion-body border-top">
                        <div class="text-editor add-list add">
                            <div class="col-lg-12">
                                <div class="add-choosen">
                                    <div class="mb-3">
                                        <div class="image-upload image-upload-two">
                                            <input type="file" name="images[]" id="image-input" multiple
                                                accept="image/*">
                                            <div class="image-uploads">
                                                <i data-feather="plus-circle" class="plus-down-add me-0"></i>
                                                <h4>Add Images</h4>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="preview-area" class="d-flex flex-wrap gap-3">
                                        <!-- Dynamic preview will appear here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @push('scripts')
                <script>
                    document.getElementById('image-input').addEventListener('change', function(event) {
                        const previewArea = document.getElementById('preview-area');
                        previewArea.innerHTML = ''; // clear previews

                        [...event.target.files].forEach((file, index) => {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const wrapper = document.createElement('div');
                                wrapper.classList.add('position-relative');

                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.alt = 'Image Preview';
                                img.style.width = '100px';
                                img.style.height = '100px';
                                img.style.objectFit = 'cover';
                                img.classList.add('rounded');

                                const removeBtn = document.createElement('span');
                                removeBtn.innerHTML = '&times;';
                                removeBtn.classList.add('position-absolute', 'top-0', 'end-0', 'bg-danger',
                                    'text-white', 'px-1');
                                removeBtn.style.cursor = 'pointer';
                                removeBtn.style.fontWeight = 'bold';
                                removeBtn.title = 'Remove Preview';
                                removeBtn.onclick = function() {
                                    wrapper.remove();
                                };

                                wrapper.appendChild(img);
                                wrapper.appendChild(removeBtn);
                                previewArea.appendChild(wrapper);
                            };
                            reader.readAsDataURL(file);
                        });
                    });
                </script>
            @endpush



        </div>

        <div class="col-lg-12">
            <div class="d-flex align-items-center justify-content-end mb-4">
                <button type="button" class="btn btn-secondary me-2">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </div>
        </div>
    </form>
@endsection
