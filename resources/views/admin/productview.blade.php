@include('admin.header');
<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                         @if (session('success'))
                                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                                    {{ session('success') }}
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                            @endif

                                            @if (session('error'))
                                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                    {{ session('error') }}
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                            @endif
                                        <div class="page-header-title">
                                            <h5 class="m-b-10">Products Details</h5>
                                            
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#!">Products</a></li>
                                            <li class="breadcrumb-item"><a href="#!">Products Details</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <div class="col-md-12">
									<div class="card">
										<div class="card-header">
											<h5>Product Details</h5>
                                            
                                            <a href="{{ url('admin/product') }}" class="btn btn-danger float-right">Back</a>  
                                            <a href="{{ url('admin/editProduct') }}/{{ $product[0]->id }}" class="btn btn-info float-right">Edit</a>  
										</div>
										<div class="card-body">
											<dl class="dl-horizontal row">
												<dt class="col-sm-2">Product Category</dt>
												<dd class="col-sm-10">{{ $product[0]->category_name }}</dd>

                                                <dt class="col-sm-2">Product Name</dt>
												<dd class="col-sm-10">{{ $product[0]->product_name }}</dd>


                                                <dt class="col-sm-2">Product Description</dt>
												<dd class="col-sm-10">{!!  $product[0]->prod_desc !!}</dd>

                                                <dt class="col-sm-2">Product Image</dt>
												<dd class="col-sm-10"><img src="{{ url('/') }}/{{$product[0]->prod_image}}" style="width: 200px;"></dd>

												 
											</dl>
										</div>



                                        <div class="card-header">
											<h5>Product Making Prosess Section</h5>
										</div>
										<div class="card-body">
											<dl class="dl-horizontal row">
												<dt class="col-sm-2">Product Category</dt>
												<dd class="col-sm-10">{!!$product[0]->making_process !!}</dd>
 

												 
											</dl>
										</div>

                                        <div class="card-header">
											<h5>Why Section</h5>
										</div>
										<div class="card-body">
											<dl class="dl-horizontal row">
												<dt class="col-sm-2">Product Category</dt>
												<dd class="col-sm-10">{!!$product[0]->why_product !!}</dd>
 

												 
											</dl>
										</div>

                                         <div class="card-header">
											<h5>Private Label Packaging Section</h5>
										</div>
										<div class="card-body">
                                            <dl class="dl-horizontal row">
												<dt class="col-sm-2">Product packing image</dt>
												<dd class="col-sm-10"> <img src="{{ url('/') }}/{{$product[0]->pack_image}}" style="width: 200px;"></dd>
                                                
                                                <dt class="col-sm-2">Product Size</dt>
												<dd class="col-sm-10">{!!$product[0]->pack_size !!}</dd>

                                                <dt class="col-sm-2">Packets are available in</dt>
												<dd class="col-sm-10">{!!$product[0]->pack_varieties !!}</dd>
 

												 
											</dl>
										</div>
									</div>
								</div>
                         
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
     
<script src="{{ asset('admin/assets/js/vendor-all.min.js') }}"></script>
<script src="{{ asset('admin/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/pcoded.min.js') }}"></script>
</body>

</html>
