@include('admin.header');
	 
	

	<!-- [ Main Content ] start -->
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
												<h5>Home</h5>
											</div>
											<ul class="breadcrumb">
												<li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
												<li class="breadcrumb-item"><a href="#!">Analytics Dashboard</a></li>
											</ul>
										</div>
									</div>
								</div>
							</div>
							<!-- [ breadcrumb ] end -->
							<!-- [ Main Content ] start -->
							<div class="row">

								<!-- product profit start -->
								 <div class="col-xl-3 col-md-6">
									<a href="{{ url('admin/banner') }}" >
									<div class="card prod-p-card bg-c-yellow">
										<div class="card-body">
											<div class="row align-items-center m-b-25">
												<div class="col">
													<h6 class="m-b-5 text-white">Total Banner</h6>
													<h3 class="m-b-0 text-white">{{ $bcount }}</h3>
												</div>
												<div class="col-auto">
													<i class="fas fa-money-bill-alt text-c-red f-18"></i>
												</div>
											</div>
											<!-- <p class="m-b-0 text-white"><span class="label label-danger m-r-10">+11%</span>From Previous Month</p> -->
										</div>
									</div>
									</a>
								</div>
								<div class="col-xl-3 col-md-6">
									<a href="{{ url('admin/category') }}" > 
									<div class="card prod-p-card bg-c-red">
										<div class="card-body">
											<div class="row align-items-center m-b-25">
												<div class="col">
													<h6 class="m-b-5 text-white">Total Category</h6>
													<h3 class="m-b-0 text-white">{{ $catcount }}</h3>
												</div>
												<div class="col-auto">
													<i class="fas fa-money-bill-alt text-c-red f-18"></i>
												</div>
											</div>
											<!-- <p class="m-b-0 text-white"><span class="label label-danger m-r-10">+11%</span>From Previous Month</p> -->
										</div>
									</div>
									</a>
								</div>
								<div class="col-xl-3 col-md-6">
									<a href="{{ url('admin/product') }}" > 
									<div class="card prod-p-card bg-c-blue">
										<div class="card-body">
											<div class="row align-items-center m-b-25">
												<div class="col">
													<h6 class="m-b-5 text-white">Total Products</h6>
													<h3 class="m-b-0 text-white">{{ $pcount }}</h3>
												</div>
												<div class="col-auto">
													<i class="fas fa-database text-c-blue f-18"></i>
												</div>
											</div>
											<!-- <p class="m-b-0 text-white"><span class="label label-primary m-r-10">+12%</span>From Previous Month</p> -->
										</div>
									</div>
									</a>
								</div>
								<div class="col-xl-3 col-md-6">
									<a href="{{ url('admin/packproduct') }}" > 
									<div class="card prod-p-card bg-c-green">
										<div class="card-body">
											<div class="row align-items-center m-b-25">
												<div class="col">
													<h6 class="m-b-5 text-white">Total Pack Product</h6>
													<h3 class="m-b-0 text-white">{{ $packcount }}</h3>
												</div>
												<div class="col-auto">
													<i class="fas fa-dollar-sign text-c-green f-18"></i>
												</div>
											</div>
											<!-- <p class="m-b-0 text-white"><span class="label label-success m-r-10">+52%</span>From Previous Month</p> -->
										</div>
									</div>
									</a>
								</div>
								<div class="col-xl-3 col-md-6">
									<a href="{{ url('admin/contact') }}" > 
									<div class="card prod-p-card bg-c-blue" style="background: linear-gradient(45deg, #b81294ff, #FFB64D) !important;">
										<div class="card-body">
											<div class="row align-items-center m-b-25">
												<div class="col">
													<h6 class="m-b-5 text-white">Total Contact us</h6>
													<h3 class="m-b-0 text-white">{{ $ccount }}</h3>
												</div>
												<div class="col-auto">
													<i class="fas fa-tags text-c-yellow f-18"></i>
												</div>
											</div>
											<!-- <p class="m-b-0 text-white"><span class="label label-warning m-r-10">+52%</span>From Previous Month</p> -->
										</div>
									</div>
									</a>
								</div>
								<div class="col-xl-3 col-md-6">
									<a href="{{ url('admin/enquiry') }}" >
									<div class="card prod-p-card bg-c-yellow"style="background: linear-gradient(45deg, #b81294ff, #4df3ffff) !important;">
										<div class="card-body">
											<div class="row align-items-center m-b-25">
												<div class="col">
													<h6 class="m-b-5 text-white">Total Contact us</h6>
													<h3 class="m-b-0 text-white">{{ $ecount }}</h3>
												</div>
												<div class="col-auto">
													<i class="fas fa-tags text-c-yellow f-18"></i>
												</div>
											</div>
											<!-- <p class="m-b-0 text-white"><span class="label label-warning m-r-10">+52%</span>From Previous Month</p> -->
										</div>
									</div>
									</a>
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
