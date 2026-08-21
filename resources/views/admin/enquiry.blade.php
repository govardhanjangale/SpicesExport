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
                                            <h5 class="m-b-10">Enquiry Details</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#!">Enquiry</a></li>
                                            <li class="breadcrumb-item"><a href="#!">Enquiry Details</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Enquiry Details</h5>
                                </div>
                                <div class="card-body table-border-style">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Sr.No</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Mobile</th>
                                                    <th>Adddress</th>
                                                    <th>City</th>
                                                    <th>Country</th>
                                                    <th>Product</th>
                                                    <th>Message</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($Enquiry as $key=> $enquiry )
                                                <tr>
                                                    <td>{{ $key+1 }}</td>
                                                    <td>{{ $enquiry->name }}</td>
                                                    <td>{{ $enquiry->email }}</td>
                                                    <td>{{ $enquiry->mobile }}</td>
                                                    <td>{{ $enquiry->adddress }}</td>
                                                    <td>{{ $enquiry->city }}</td>
                                                    <td>{{ $enquiry->country }}</td>
                                                    <td>{{ $enquiry->product }}</td>
                                                    <td>{{ $enquiry->message }}</td> 
                                                    <td> 
                                                        <a href="{{ url('') }}/admin/enquirydelete/{{$enquiry->id}}"class="btn btn-danger btn-sm">Delete</a>
                                                    </td>
                                                </tr>
                                                @endforeach 
                                            </tbody>
                                        </table>
                                        
 
                                    </div>
                                    {!! $Enquiry->links('vendor.pagination.bootstrap-5') !!}
                                    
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
