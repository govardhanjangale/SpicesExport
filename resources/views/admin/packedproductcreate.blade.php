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
                                            <div class="page-header-title">
                                                <h5 class="m-b-10">Create Category</h5>
                                            </div>
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                                                <li class="breadcrumb-item"><a href="#!">Category</a></li>
                                                <li class="breadcrumb-item"><a href="#!">Create Category</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <div class="row"> 
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5>Add Category</h5>
                                            <hr>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <form method="post" enctype="multipart/form-data" action="">
                                                        <div class="form-group">
                                                            <label for="cat">Product name</label>
                                                            <input type="text" class="form-control" id="cat" aria-describedby="category" placeholder="Enter Category Name" name="category_name">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="cat">Product Size</label>
                                                            <input type="text" class="form-control" id="cat" aria-describedby="category" placeholder="Enter Category Name" name="category_name">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="exampleInputPassword1">Category Image</label>
                                                            <input type="file" class="form-control" id="cat_image" name="cat_image">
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
     
    <script src="{{ asset('admin/assets/js/vendor-all.min.js') }}"></script>
<script src="{{ asset('admin/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/pcoded.min.js') }}"></script>
</body>

</html>
