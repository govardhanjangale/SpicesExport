@include('user.header')
 
	<!-- BANNER -->
	<div id="slides" class="section banner">
		<ul class="slides-container">
            @foreach ($banner as $banners)
            <li>
                <img src="{{ url('/') }}/{{ $banners->image }}">
                <div class="overlay-bg"></div>
				<div class="container">
					<div class="wrap-caption">
						{!!  $banners->description!!}
						<a href="#" class="btn btn-primary" title="LEARN MORE">ENQUIRY</a> <a href="#" class="btn btn-secondary" title="CONTACT US">CONTACT US</a>
					</div>
				</div>
			</li>
            @endforeach
        </ul>

		<nav class="slides-navigation">
			<div class="container">
				<a href="#" class="next">
					<i class="fa fa-chevron-right"></i>
				</a>
				<a href="#" class="prev">
					<i class="fa fa-chevron-left"></i>
				</a>
	      	</div>
	    </nav>
		
	</div>

	<!-- ABOUT FEATURE -->
	<div class="section feature overlap">
		<div class="container">

			<div class="row">
				
				<div class="col-sm-4 col-md-4" >
					 
					<!-- BOX 1 -->
					<div class="box-icon-2"style="background: linear-gradient(45deg, #b73a3a, #fec656) !important;">
						<div class="icon" style="text-align:center">
							<div class="fa fa-check-circle"style="text-align:center"></div>
						</div>
						<div class="body-content">
							<div class="heading" style="text-align:center">QUALITY</div>
							All our spices are handpicked, double refined and grounded to perfection. This assures premium quality  flavor and richness. <br><br>
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<!-- BOX 2 -->
					<div class="box-icon-2"style="background: linear-gradient(45deg, #b73a3a, #fec656) !important;">
						<div class="icon">
							<div class="fa fa-thumbs-up"></div>
						</div>
						<div class="body-content">
							<div class="heading"style="text-align:center">PURITY</div>
							We are a paramount Indian spices supplier across Pan-India. We supply to wholesalers and HORECA hotels, restaurants and caterers industry.
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<!-- BOX 3 -->
					<div class="box-icon-2"style="background: linear-gradient(45deg, #b73a3a, #fec656) !important;">
						<div class="icon">
							<div class="fa fa-users"> </div>
							
						</div>
						<div class="body-content">
							<div class="heading"style="text-align:center">AUTHENTICITY</div>
							We understand that what makes food delicious is a blend of authentic spices. You can depend on us to supply  with original and non-adulterated spices.
						</div>
					</div>
				</div>
				
			</div>

			<div class="row">
				<div class="col-sm-12 col-md-12">
					<h2 class="section-heading">
						We do Export
					</h2>
				</div>
			</div>

			<div class="row">
				<!-- <div class="col-sm-5 col-md-5">
					<div class="jumbo-heading">
						<h2>We Do Export</h2>
						<span class="fa fa-paper-plane-o"></span>
					</div>
				</div> -->
				
				<div class="col-sm-12 col-md-12">
					<p class="lead">Indian spices manufacturers, wholesale spices suppliers & exporters in India</p>
					 

<p>A revolutionary initiative by Mr. Akash Balasaheb Solaskar & Team in FMCG & spices industry in form of Pratap Enterprises.
An Authentic Indian spices company born in Satara, Maharashtra  and managed from our head office in Pune.</p>

<p>Started with an small local business has now grown into a trusted name supplying pure, grounded spices across the country. Today, we are preparing to take the authentic flavor of Indian spices to customers around the world.
</p>
<p>The Director of the company  Mr. Akash Balasaheb Solaskar, who has saw the seed of company with the principles of honesty, quality and customer trust & satisfaction. Under his vast experience of food & packing industry with expert guidance, company created a strong domestic presence focusing more on hotel & canteen Industries and  now focused on expanding into international markets to becoming India's leading & best Spices & FMCG product exporter.
</p>
<p>At Pratap Enterprises, Purity is our promise. Every product every spices  processed at our unit is without any adulteration, mixing &  artificial enhancement. 
The result is a product that carries its natural aroma, color and taste — exactly the way specially Traditional Indian & Maharashtrian spices are meant to be.
</p>
<p>For Business collaboration & ease of doing business with our International clients, we also offer customized packaging and private-label solutions& white labeling of packages , allowing businesses to launch or expand their own brands as per requirment.
</p>
<p>With this thought, we are committed to delivering clean, reliable and authentic spices to homes and businesses worldwide accross the Globe.
	</p>			</div>

				

			</div>

		</div>
	</div>
	 
	<!-- ABOUT COMPANY -->
	<div class="section why section-border bglight">
		<div class="container">
			<div class="row">
				
				<div class="col-sm-5 col-md-5">
					<div class="director-image"> 
						<img src="{{ url('/') }}/img/index1.png" alt="bos-photo">
					</div>
					<div class="margin-bottom-30"></div>
				</div>
				<div class="col-sm-7 col-md-7">
					<h3 class="director-title">The Leading Turmeric exporters in India</h3> 
					<div class="margin-bottom-30"></div>
					<p>
						At Pratap Enterprises is one of the best turmeric exporters in India. We at  Pratap Enterprises spices are the leading Indian spices manufacturer, and our strength and competence lies in organic and conventional turmeric powder that has immense nutrition values. 

</p><picture>At Pratap Enterprises is one of the prominent names as turmeric powder and fingers manufacturers, suppliers and exporters in India.
</p>
					<p>&nbsp;</p>
						
					<blockquote>
						<p>With this thought, we are committed to delivering clean, reliable and authentic spices to homes and businesses worldwide accross the Globe.</p>
					</blockquote>
				</div>
				
			</div>
		</div>
	</div>
	 
	<!-- PROJECTS -->
	<div class="section project">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<h2 class="section-heading white">
						Our Products
					</h2>
				</div>
			</div>
			 
			<div class="row grid-services">
                @foreach ($products as $product)
                <div class="col-sm-6 col-md-4 eco manufacturing gas">
					<div class="box-image-4">
						<a href="{{ url('/') }}/our-products/{{$product->id}}" title="Industrial Complex">
							<div class="media">
								 
                                <img src="{{ url('/') }}/{{$product->prod_image}}" lass="img-responsive">
							</div>
							<div class="body">
								<div class="content">
									<h4 class="title">{{$product->product_name}}</h4>
									<span class="category">{{$product->category_name}}</span>
								</div>
							</div>
						</a>
					</div>
				</div>
                @endforeach
				 
				 
				 


			</div>
		</div>
	</div>
	 
	<!-- SERVICES -->
	<div class="section services">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<h2 class="section-heading">
						Packed Products
					</h2>
				</div>
			</div>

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
		                <a href="{{ url('/') }}/packed-products" class="title">{{ $pack->pack_product_name }}</a>
		                <!-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit sed</p> -->
		                <a href="{{ url('/') }}/packed-products" class="readmore">READ MORE</a>
		              </div>
		            </div>
				</div>
			@endforeach
				 
				
				 
				  		
				
			</div>
		</div>
	</div> 
	
	<!-- TESTIMONIALS --> 
	<div class="section testimony bglight">
		<div class="container">
			
			<div class="row">
				
				<div class="col-sm-12 col-md-12">

					<div class="row">
						<div class="col-sm-12 col-md-12">
							<h2 class="section-heading">
								Happy Clients
							</h2>
						</div>
					</div>

					<div id="owl-testimony">
						<div class="item">
							<div class="testimonial-1">
				             
				              <div class="body">
				                <div class="title">Govardhan</div>
				                <div class="company">test</div>
				                <p>test data. </p>
				              </div>
				            </div>
						</div>
						<div class="item">
				            <div class="testimonial-1">
				             
				              <div class="body">
				                <div class="title">Govardhan</div>
				                <div class="company">test</div>
				                <p>test data. </p>
				              </div>
				            </div>
						</div>
						<div class="item">
				            <div class="testimonial-1">
				             
				              <div class="body">
				                <div class="title">Govardhan</div>
				                <div class="company">Manufacture ltd</div>
				                <p>test data. </p>
				              </div>
				            </div>
						</div>
						<div class="item">
				            <div class="testimonial-1">
				               
				              <div class="body">
								<div class="title">Govardhan</div>
				                <div class="company">Manufacture ltd</div>
				                <p>test data. </p>
							  </div>
				            </div>
						</div>
						
						
					</div>
					
				</div>

			</div>
		</div>
	</div>
	
	<!-- CTA -->
	<div class="section cta">
		<div class="container">
			
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="cta-info">
						<h3>Whenever you need top-quality spices, we’re here for you.</h3>
						<!-- <p>We provide innovative solutions for sustainable progress. Our professional team works to increase productivity and cost effectiveness on the market</p> -->
						<a href="{{ url('/') }}/product-enquiry" title="" class="btn btn-cta">CONTACT US</a>
					</div>
				</div>
			</div>
		</div>
	</div>

 

	<!-- CLIENT -->
	<!-- <div class="section stat-client">
		<div class="container">
			
			<div class="row">
				
				<div class="col-sm-3 col-md-3">
					<div class="client-img">
						<a href="#"><img src="images/partners-1.png" alt="" class="img-responsive"></a>
					</div>
				</div>

				<div class="col-sm-3 col-md-3">
					<div class="client-img">
						<a href="#"><img src="images/partners-2.png" alt="" class="img-responsive"></a>
					</div>
				</div>

				<div class="col-sm-3 col-md-3">
					<div class="client-img">
						<a href="#"><img src="images/partners-3.png" alt="" class="img-responsive"></a>
					</div>
				</div>

				<div class="col-sm-3 col-md-3">
					<div class="client-img">
						<a href="#"><img src="images/partners-4.png" alt="" class="img-responsive"></a>
					</div>
				</div>

				
			</div>
		</div>
	</div> -->
	 
	 @include('user.footer')