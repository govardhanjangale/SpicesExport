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
                                            <h5 class="m-b-10">Packed Product Details</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#!">Packed Product</a></li>
                                            <li class="breadcrumb-item"><a href="#!">Packed Product Details</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Packed Product Details</h5>
                                    <a href="{{ url('admin/addpackproduct') }}" class="btn btn-info float-right">Add Packed Product</a>  
                                </div>
                                <div class="card-body table-border-style">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Sr.No</th>
                                                    <th>Pack Product Name</th>
                                                    <th>Avalible</th>
                                                    <th>Image</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($PackedProducts as $key=> $PackedProduct )
                                                <tr>
                                                    <td>{{ $key+1 }}</td>
                                                    <td>{{ $PackedProduct->pack_product_name }}</td>
                                                    <td>{{ $PackedProduct->available }}</td>
                                                    <td><img src="{{ url('/') }}/{{ $PackedProduct->pack_prod_image }}" style="width: 80px;"></td>
                                                    <td>
                                                        <a href="{{ url('') }}/admin/editpackProduct/{{$PackedProduct->id}}"class="btn btn-info btn-sm">Edit</a>
                                                        <a href="{{ url('') }}/admin/deletepackProduct/{{$PackedProduct->id}}"class="btn btn-danger btn-sm">Delete</a>
                                                        
                                                    </td>
                                                </tr>
                                                @endforeach 
                                            </tbody>
                                        </table>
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
