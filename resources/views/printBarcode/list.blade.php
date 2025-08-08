@extends('layouts.app')
@section('content')
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4 class="fw-bold">Print Barcode</h4>
                <h6>Manage your barcodes</h6>
            </div>
        </div>
        <div class="d-flex align-items-center">
            <ul class="table-top-head">
                <li><a data-bs-toggle="tooltip" title="Refresh"><i class="ti ti-refresh"></i></a></li>
                <li><a data-bs-toggle="tooltip" title="Collapse" id="collapse-header"><i class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
        </div>
    </div>

    <div class="barcode-content-list">
        <form>
            <div class="row">
                <div class="col-lg-6 col-12">
                    <div class="mb-3">
                        <label class="form-label">Warehouse<span class="text-danger ms-1">*</span></label>
                        <select class="select" name="warehouse_id" id="warehouse-select">
                            <option value="">Select</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                        <div class="position-relative">
                            <input type="text" class="form-control ps-5" placeholder="Search Product by Code"
                                id="product-search">
                            <i data-feather="search"
                                class="feather-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        </div>
                    </div>
                    <div class="dropdown-menu search-dropdown  mt-2" id="product-results"></div>
                </div>
            </div>
    </div>
    </form>

    <div class="col-lg-12">
        <div class="p-3 bg-light rounded border mb-3">
            <div class="table-responsive rounded border">
                <table class="table" id="product-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Code</th>
                            <th>Qty</th>
                            <th class="text-center no-sort bg-secondary-transparent"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
     <div class="paper-search-size">
                            <div class="row align-items-center">
                                <div class="col-lg-6">
                                    <form class="mb-0">
                                        <label class="form-label">Paper Size<span class="text-danger ms-1">*</span></label>
                                        <select class="select">
                                            <option>Select</option>
                                            <option>A3</option>
                                            <option>A4</option>
                                            <option>A5</option>
                                            <option>A6</option>
                                        </select>
                                    </form>
                                </div>
                                <div class="col-lg-6 pt-3">
                                    <div class="row">
										{{-- <div class="col-sm-4">
											<div class="search-toggle-list">
												<p>Show Store Name</p>
												<div class="m-0">
													<div class="status-toggle modal-status d-flex justify-content-between align-items-center">
														<input type="checkbox" id="user7" class="check" checked>
														<label for="user7" class="checktoggle mb-0"></label>
													</div>
												</div>
											</div> 
										</div>     --}}
                                            
										<div class="col-sm-4">
											<div class="search-toggle-list">
												<p>Show Product Name</p>
												<div class="m-0">
													<div class="status-toggle modal-status d-flex justify-content-between align-items-center">
														<input type="checkbox" id="user8" class="check" checked>
														<label for="user8" class="checktoggle mb-0"></label>
													</div>
												</div>
											</div> 
										</div>
    
    
										<div class="col-sm-4">
											<div class="search-toggle-list">
												<p>Show Price</p>
												<div class="m-0">
													<div class="status-toggle modal-status d-flex justify-content-between align-items-center">
														<input type="checkbox" id="user9" class="check" checked>
														<label for="user9" class="checktoggle mb-0">	</label>
													</div>
												</div>
											</div> 
										</div> 
                                    </div>                                                               
                                </div>
                            </div>
                        </div> 

                        <div class="search-barcode-button">                            
							<a href="javascript:void(0);" class="btn btn-submit btn-primary me-2 mt-0" data-bs-toggle="modal" data-bs-target="#prints-barcode">
                                <span><i class="fas fa-eye me-1"></i></span>Generate Barcode
							</a>
                            <a href="javascript:void(0);" class="btn btn-cancel btn-secondary fs-13 me-2">
                                <span><i class="fas fa-power-off me-1"></i></span>Reset Barcode
							</a>
                            <a href="javascript:void(0);" class="btn btn-cancel btn-danger close-btn">
                                <span><i class="fas fa-print me-1"></i></span>Print Barcode
							</a>
                        </div>
    </div>
    <div class="modal fade" id="prints-barcode">
			<div class="modal-dialog modal-dialog-centered stock-adjust-modal barcode-modal">
				<div class="modal-content">
					<div class="modal-header">
						<div class="page-title">
							<h4>Barcode</h4>
						</div>
						<button type="button" class="close bg-danger text-white fs-16 shadow-none" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body pb-0">
						<div class="d-flex justify-content-end">
							<a href="javascript:void(0);" class="btn btn-cancel close-btn btn-danger shadow-none">
							<span><i class="fas fa-print me-2"></i></span>                                  
							Print Barcode</a>
						</div>
						<div class="barcode-scan-header">
							<h5>Nike Jordan</h5>
						</div>
						<div class="row">
							<div class="col-sm-4">
								<div class="barcode-scanner-link text-center">
									<h6>Grocery Alpha</h6>
									<p>
										Nike Jordan
									</p>
									<p>Price: $400</p> 
									<div class="barscaner-img">
										<img src="assets/img/barcode/barcode-01.png" alt="Barcode" class="img-fluid">
									</div>                                           
								</div>                                                
							</div>
							<div class="col-sm-4">
								<div class="barcode-scanner-link text-center">
									<h6>Grocery Alpha</h6>
									<p>
										Nike Jordan
									</p>
									<p>Price: $400</p> 
									<div class="barscaner-img">
										<img src="assets/img/barcode/barcode-01.png" alt="Barcode" class="img-fluid">
									</div>                                           
								</div>                                                
							</div>
							<div class="col-sm-4">
								<div class="barcode-scanner-link text-center">
									<h6>Grocery Alpha</h6>
									<p>
										Nike Jordan
									</p>
									<p>Price: $400</p> 
									<div class="barscaner-img">
										<img src="assets/img/barcode/barcode-01.png" alt="Barcode" class="img-fluid">
									</div>                                           
								</div>                                                
							</div>
						</div>   
						
						<div class="barcode-scan-header">
							<h5>Apple Series 5 Watch</h5>
						</div>
						<div class="row">
							<div class="col-sm-4">
								<div class="barcode-scanner-link text-center">
									<h6>Grocery Alpha</h6>
									<p>
										Apple Series 5 Watch
									</p>
									<p>Price: $300</p> 
									<div class="barscaner-img">
										<img src="assets/img/barcode/barcode-02.png" alt="Barcode" class="img-fluid">
									</div>                                           
								</div>                                                
							</div>
						</div>  
					</div>
				</div>
			</div>
		</div>

    

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#warehouse-select').change(function() {
                $('#product-search').val('');
                $('#product-results').empty().hide();
                $('#product-table tbody').empty();
            });

            $('#product-search').on('keyup', function() {
                let query = $(this).val();
                let warehouseId = $('#warehouse-select').val();

                if (query.length > 1 && warehouseId) {
                    $.ajax({
                        url: '/search-products-by-warehouse',
                        method: 'GET',
                        data: {
                            warehouse_id: warehouseId,
                            keyword: query
                        },
                        success: function(response) {
                            let dropdown = $('#product-results');
                            dropdown.empty().show();
                            if (response.length) {
                                response.forEach(product => {
                                    dropdown.append(
                                        `<div class="dropdown-item product-item" data-product='${JSON.stringify(product)}'>${product.name}</div>`
                                    );
                                });
                            } else {
                                dropdown.append(
                                    '<div class="dropdown-item">No products found</div>');
                            }
                        }
                    });
                } else {
                    $('#product-results').hide();
                }
            });

            $(document).on('click', '.product-item', function() {
                let product = $(this).data('product');

                let row = `<tr>
            <td>
                <div class="d-flex align-items-center">
                    <a href="#" class="avatar avatar-md me-2">
                        <img src="${product.image}" alt="product" class="img-fluid">
                    </a>
                    <a href="#">${product.name}</a>
                </div>
            </td>
            <td>${product.sku ?? '--'}</td>
            <td>${product.code ?? '--'}</td>
            <td>
               <div class="product-quantity d-flex align-items-center border-secondary-transparent">
    <button type="button" class="btn btn-sm btn-light qty-change" data-action="decrease">-</button>
    <input type="text" class="form-control form-control-sm text-center mx-1 quntity-input" value="1" style="width: 60px;">
    <button type="button" class="btn btn-sm btn-light qty-change" data-action="increase">+</button>
</div>
            </td>
            <td class="action-table-data text-center">
                <a class="barcode-delete-icon text-danger" href="javascript:void(0);">
                    <i data-feather="trash-2"></i>
                </a>
            </td>
        </tr>`;

                $('#product-table tbody').append(row);
                $('#product-results').hide();
                $('#product-search').val('');
                feather.replace(); // re-render feather icons
            });

            // Quantity Increment/Decrement
            $(document).on('click', '.qty-change', function() {
                let input = $(this).siblings('.quntity-input');
                let currentVal = parseInt(input.val()) || 1;
                let action = $(this).data('action');

                if (action === 'decrease' && currentVal > 1) {
                    input.val(currentVal - 1);
                } else if (action === 'increase') {
                    input.val(currentVal + 1);
                }
            });

            // Remove row
            $(document).on('click', '.barcode-delete-icon', function() {
                $(this).closest('tr').remove();
            });
        });
    </script>
@endsection
