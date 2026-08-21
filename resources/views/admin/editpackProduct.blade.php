@include('admin.header');
    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ breadcrumb ] start -->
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
                                                <h5 class="m-b-10">Update Pack Product</h5>
                                            </div>
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                                                <li class="breadcrumb-item"><a href="#!">Pack Product</a></li>
                                                <li class="breadcrumb-item"><a href="#!">Update Pack Product</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <div class="row"> 
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
											<h5>Edit Pack Product</h5>
                                            <a href="{{ url('admin/packproduct') }}" class="btn btn-danger float-right">Back</a>  
                                            
										</div>
                                        <div class="card-body">
                                            
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <form method="post" enctype="multipart/form-data" action="{{ url('admin/updatepackProduct/'. $PackedProducts->id) }}">
                                                        @csrf
                                                        @method('put')
                                                        <div class="form-group">
                                                            <label for="cat">Pack Product name</label>
                                                            <input type="text" class="form-control" id="pack_product_name" aria-describedby="pack_product_name" placeholder="Enter  Name" name="pack_product_name" value="{{$PackedProducts->pack_product_name  }}">

                                                            
                                                           @error('pack_product_name')
                                                           <p class="text-danger mb-1">{{ $message }}</p>
                                                           @enderror
                                                        </div>

                                                        
                                                        <div class="form-group">
                                                            <label for="cat">packets are available in</label>
                                                             <input type="text" class="form-control" id="available" aria-describedby="available" placeholder="Enter Value" name="available"value="{{ $PackedProducts->available }}">

                                                            @error('prod_desc')
                                                           <p class="text-danger mb-1">{{ $message }}</p>
                                                           @enderror
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-8">
                                                                <div class="form-group">
                                                                    <label for="exampleInputPassword1"> Image</label>
                                                                    <input type="file" class="form-control" id="pack_prod_image" name="pack_prod_image">
                                                                    @error('pack_prod_image')
                                                                        <p class="text-danger mb-1">{{ $message }}</p>
                                                                    @enderror
                                                                </div>

                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="exampleInputPassword1">Old Image</label>
                                                                    <img src="{{ url('/') }}/{{ $PackedProducts->pack_prod_image }}" style="width: 80px;">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        
                                           


                                                        
                                                        
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                    </form>
                                                </div>
                                                 
                                            </div>
                                            
                                             
                                            
                                        </div>
                                    </div>
                                    
                                </div>
                                <!-- [ form-element ] end -->
                                <!-- [ Main Content ] end -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     <script>
CKEDITOR.replace('description'); 
</script>
    <script src="{{ asset('admin/assets/js/vendor-all.min.js') }}"></script>
<script src="{{ asset('admin/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/pcoded.min.js') }}"></script>
</body>

</html>
