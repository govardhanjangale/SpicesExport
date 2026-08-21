@include('user.header')
	<!-- BANNER -->
	<div class="section banner-page about">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="title-page">Our packed products</div>
					<ol class="breadcrumb">
						<li><a href="{{url('/')  }}">Home</a></li>
						<li class="active">Products</li>
					</ol>
				</div>
			</div>
		</div>
	</div>

	<!-- Team -->
	<div class="section why overlap">
		<div class="container">
			<div class="row">

                @foreach ($packProduct as $pack )
                <div class="col-sm-6 col-md-4">
					<!-- BOX 2 -->
					<div class="feature-box-8"style="background: linear-gradient(45deg, #b73a3a, #fec656) !important;">
		              <div class="media">
		                <img src="{{ url('/') }}/{{ $pack->pack_prod_image }}" alt="rud" class="img-responsive">
		              </div>
		              <div class="body">
		                <div class="icon-holder">
		                  <span class="fa fa-leaf"></span>
		                </div>
		                <a href="#" class="title"><h3>{{ $pack->pack_product_name }}</h3></a><br>
		                <p class="title">packets are available in</p><p> {{ $pack->available }}</p> 
		              </div>
		            </div>
				</div>
                
                @endforeach
				 
				
            </div>
		</div>
	</div>
     
 

 

@include('user.footer')