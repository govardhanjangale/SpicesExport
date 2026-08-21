@include('user.header')
	<!-- BANNER -->
	<div class="section banner-page about">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="title-page">{{ $ProductById->product_name }}</div>
					<ol class="breadcrumb">
						<li><a href="{{ url('/') }}">Home</a></li>
						<li class="active">Products</li>
					</ol>
				</div>
			</div>
		</div>
	</div>

	<!-- Team --><br><br>
	<div class="section why overlap ">
       
		<div class="container">


		<div class="row">
				<div class="col-sm-12 col-md-12">
					<h2 class="section-heading">
						{{ $ProductById->product_name }}
					</h2>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-12 col-md-12">
					 

                     
					<div class="col-sm-4 col-md-4">
                        <div class="panel">
							 <img src="{{ url('/') }}/{{$ProductById->prod_image}}" lass="img-responsive">
						</div>
					</div>
					<div class="col-sm-4 col-md-8">
						<!-- ITEM 3 -->
						<div class="panel">
                            {!! $ProductById->prod_desc !!}
                             <div class="container">
					<div class="wrap-caption"> 
						<a href="{{ url('/') }}/product-enquiry" class="btn btn-primary" title="LEARN MORE">ENQUIRY</a>
					</div>
				</div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>	

    <div class="section why section-border bglight">
		<div class="container">
			<div class="row">
                {!! $ProductById->making_process!!}
            </div>
		</div>
	</div>

    <div class="section why ">
		<div class="container">
			<div class="row">
                {!! $ProductById->why_product !!}
            </div>
		</div>
	</div>

    <!-- <div class="section why section-border bglight">
		<div class="container">
			<div class="row">
                {!! $ProductById->why_product !!}
            </div>
		</div>
	</div> -->


    <div class="section why overlap ">
		<div class="container">
			<div class="row">
                <h2 class="section-heading">PRIVATE LABEL PACKAGING</h2>
				<div class="col-sm-12 col-md-12">
					<div class="col-sm-4 col-md-4">
						<!-- ITEM 1 -->
						<div class="panel ">
                            <img src="{{ url('/') }}/{{$ProductById->pack_image}}" lass="img-responsive">
						</div>
					</div>
					 
					<div class="col-sm-4 col-md-8">
						<!-- ITEM 3 -->
						<div class="panel panel-pricing">
							
							<div class="panel-body">
                                <h3>Pack Size</h3> 
								<table class="table">
									<tbody>
										<tr><td> {{$ProductById->pack_size}}</td></tr> 
									</tbody>
								</table>
							</div>

                            
							<div class="panel-body">
                                <h3>Packaging Varieties</h3> 
								<table class="table">
									<tbody>
										<tr><td> {{$ProductById->pack_varieties}}</td></tr> 
									</tbody>
								</table>
							</div>
							 
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>

@include('user.footer')