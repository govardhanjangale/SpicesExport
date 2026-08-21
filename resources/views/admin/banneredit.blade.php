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
                                                <h5 class="m-b-10">Update Banner</h5>
                                            </div>
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                                                <li class="breadcrumb-item"><a href="#!">Banner</a></li>
                                                <li class="breadcrumb-item"><a href="#!">Update Banner</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <div class="row"> 
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
											<h5>Edit Banner</h5>
                                            <a href="{{ url('admin/banner') }}" class="btn btn-danger float-right">Back</a>  
                                            
										</div>
                                        <div class="card-body">
                                            
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <form method="post" enctype="multipart/form-data" action="{{ url('admin/bannerupdate/'. $banner->id) }}">
                                                        @csrf
                                                        @method('put')
                                                        <div class="form-group">
                                                            <label for="cat">Banner name</label>
                                                            <input type="text" class="form-control" id="title" aria-describedby="title" placeholder="Enter Banner Name" name="title" value="{{$banner->title  }}">

                                                            
                                                           @error('title')
                                                           <p class="text-danger mb-1">{{ $message }}</p>
                                                           @enderror
                                                        </div>

                                                        <div class="row">
                                                <div class="col-md-8">
                                                    <div class="form-group">
                                                            <label for="exampleInputPassword1">Banner Image</label>
                                                            <input type="file" class="form-control" id="image" name="image">
                                                             @error('image')
                                                           <p class="text-danger mb-1">{{ $message }}</p>
                                                           @enderror
                                                        </div>

                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                            <label for="exampleInputPassword1">Old Image</label>
                                                             <img src="{{ url('/') }}/{{ $banner->image }}" style="width: 80px;">
                                                        </div>

                                                </div>
                                                 </div>
                                                <div class="form-group">
                                                            <label for="cat">Banner Description</label>
                                                            <textarea class="form-control" id="description" aria-describedby="description" placeholder="Enter Product Description" name="description">{{ $banner->description }} </textarea> 
                                                         @error('prod_desc')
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
