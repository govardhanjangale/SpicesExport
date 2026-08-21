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
                                                <h5 class="m-b-10">Create Product</h5>
                                                
                                            </div>
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                                                <li class="breadcrumb-item"><a href="#!">Product</a></li>
                                                <li class="breadcrumb-item"><a href="#!">Create Product</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <div class="row"> 
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
											<h5>Product Details</h5>
                                            
                                            <a href="{{ url('admin/product') }}" class="btn btn-danger float-right">Back</a>  
                                            <a href="{{ url('admin/viewProduct') }}/{{ $product[0]->id }}" class="btn btn-info float-right">View</a>  
										</div>
                                        <div class="card-body">
                                            
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <form method="post" enctype="multipart/form-data" action="{{ url('admin/updateProduct/' . $product[0]->id) }}">
                                                        @csrf
                                                       @method('PUT')
                                                        <div class="form-group">
                                                            <label for="cat">Select Category name</label>
                                                            <select class="form-control" name="cat_id" id="cat_id">
                                                            <option value="">Select Category</option>
                                                            @foreach ($category as $cat)
                                                                <option value="{{ $cat->id }}" 
                                                                    {{ $product[0]->cat_id == $cat->id ? 'selected' : '' }}>
                                                                    {{ $cat->cat_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                         @error('cat_id')
                                                           <p class="text-danger mb-1">{{ $message }}</p>
                                                           @enderror
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="cat">Product name</label>
                                                            <input type="text" class="form-control" id="product_name" aria-describedby="Product" placeholder="Enter Product Name" name="product_name" value="{{ $product[0]->product_name }}"> 
                                                         @error('product_name')
                                                           <p class="text-danger mb-1">{{ $message }}</p>
                                                           @enderror
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-8">
                                                                <div class="form-group">
                                                                    <label for="exampleInputPassword1">Product Image</label>
                                                                    <input type="file" class="form-control" id="prod_image" name="prod_image">
                                                                
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="exampleInputPassword1">Old Image :-</label>
                                                                    <img src="{{ url('/') }}/{{$product[0]->prod_image}}" style="width: 200px;">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- <div class="row">
                                                            <div class="col-md-8">
                                                                <div class="form-group">
                                                                    <label for="exampleInputPassword1">Banner Image</label>
                                                                    <input type="file" class="form-control" id="banner_image" name="banner_image">
                                                                
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="exampleInputPassword1">Old Image :-</label>
                                                                    <img src="{{ url('/') }}/{{$product[0]->banner_image}}" style="width: 200px;">
                                                                </div>
                                                            </div>
                                                        </div> -->
                                                        

                                                        <div class="form-group">
                                                            <label for="cat">Product Description</label>
                                                            <textarea class="form-control" id="prod_desc" aria-describedby="prod_desc" placeholder="Enter Product Description" name="prod_desc"> {{ $product[0]->prod_desc }}</textarea> 
                                                        @error('prod_desc')
                                                           <p class="text-danger mb-1">{{ $message }}</p>
                                                           @enderror
                                                        </div>
                                                        <h5>Product process Section</h5>
                                                        <hr>
                                                        <div class="form-group">
                                                             
                                                            
                                                            <textarea class="form-control" id="making_process" aria-describedby="making_process" placeholder="Enter Product Description" name="making_process">{{ $product[0]->making_process }} </textarea> 
                                                        @error('making_process')
                                                           <p class="text-danger mb-1">{{ $message }}</p>
                                                           @enderror
                                                        </div>

                                                         <h5>Why Section</h5>
                                                        <hr>
                                                        <div class="form-group">
                                                            
                                                            <textarea class="form-control" id="why_product" aria-describedby="why_product" placeholder="Enter Product Description" name="why_product">{{ $product[0]->why_product }} </textarea> 
                                                        @error('why_product')
                                                           <p class="text-danger mb-1">{{ $message }}</p>
                                                           @enderror
                                                        </div>

                                                        <h5>Private Label Packaging Section</h5>
                                                        <hr>
                                                        

                                                        <div class="row">
                                                            <div class="col-md-8">
                                                                <div class="form-group">
                                                                    <label for="exampleInputPassword1">Product packing Image</label>
                                                                    <input type="file" class="form-control" id="pack_image" name="pack_image">
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="exampleInputPassword1">Old Image :-</label>
                                                                    <img src="{{ url('/') }}/{{$product[0]->pack_image}}" style="width: 200px;">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="cat">Pack Size</label>
                                                            <input type="text" class="form-control" id="pack_size" aria-describedby="pack_size" placeholder="Enter Product Name" name="pack_size" value="{{ $product[0]->pack_size }}">
                                                        @error('pack_size')
                                                           <p class="text-danger mb-1">{{ $message }}</p>
                                                           @enderror
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="cat">Packaging Varieties</label>
                                                            <input type="text" class="form-control" id="pack_varieties" aria-describedby="pack_varieties" placeholder="Enter Product Name" name="pack_varieties"value="{{ $product[0]->pack_varieties }}">
                                                        @error('pack_varieties')
                                                           <p class="text-danger mb-1">{{ $message }}</p>
                                                           @enderror
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                    </form>
                                                </div>
                                            </div>


                                            
                                             
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     <script>
CKEDITOR.replace('prod_desc');
CKEDITOR.replace('making_process');
CKEDITOR.replace('why_product');
</script>
    <script src="{{ asset('admin/assets/js/vendor-all.min.js') }}"></script>
<script src="{{ asset('admin/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/pcoded.min.js') }}"></script>
</body>

</html>
