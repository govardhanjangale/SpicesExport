@include('user.header')
	<!-- BANNER -->
	<div class="section banner-page about">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="title-page">Product Enquiry</div>
					<ol class="breadcrumb">
						<li><a href="{{ url('/') }}">Home</a></li>
						<li class="active">Contact</li>
					</ol>
				</div>
			</div>
		</div>
	</div>

	@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

	<!-- Team -->
	 
<!-- ABOUT FEATURE -->
	<div class="section feature overlap">
		<div class="container">
 

			<div class="row">
				<div class="col-sm-12 col-md-12">
					<h2 class="section-heading">
						COMPANY OVERVIEW
					</h2>
				</div>
			</div>

			<div class="row">
				 
				<div class="col-sm-12 col-md-12">
                    <p>
                        A revolutionary initiative by Mr. Akash Balasaheb Solaskar & Team in FMCG & spices industry in form of Pratap Enterprises.
                        An Authentic Indian spices company born in Satara, Maharashtra  and managed from our head office in Pune.</p>

                    <p>
                        Started with an small local business has now grown into a trusted name supplying pure, grounded spices across the country. Today, we are preparing to take the authentic flavor of Indian spices to customers around the world.
                    </p>
                    <p>
                        The Director of the company  Mr. Akash Balasaheb Solaskar, who has saw the seed of company with the principles of honesty, quality and customer trust & satisfaction. Under his vast experience of food & packing industry with expert guidance, company created a strong domestic presence focusing more on hotel & canteen Industries and  now focused on expanding into international markets to becoming India's leading & best Spices & FMCG product exporter.
                    </p>
                    <p>
                        At Pratap Enterprises, Purity is our promise. Every product every spices  processed at our unit is without any adulteration, mixing &  artificial enhancement. 
                        The result is a product that carries its natural aroma, color and taste — exactly the way specially Traditional Indian & Maharashtrian spices are meant to be.
                    </p>
                    <p>
                        For Business collaboration & ease of doing business with our International clients, we also offer customized packaging and private-label solutions& white labeling of packages , allowing businesses to launch or expand their own brands as per requirment.
                    </p>
                    <p>
                        With this thought, we are committed to delivering clean, reliable and authentic spices to homes and businesses worldwide accross the Globe.
                    </p>
                </div>
            </div>
        </div>
	</div>
	 
 

	<!-- Statistic -->
	<div class="section statistic bgsection">
		<div class="container">
			<div class="row">
				
				<div class="col-sm-3 col-md-3">
					<div class="counter-1">
			            <div class="counter-number">
			              10+  
			            </div>
			            <div class="counter-title">Offices<br> Worldwide </div>
		          	</div>
				</div>
				<div class="col-sm-3 col-md-3">
					<div class="counter-1">
			            <div class="counter-number">
			              200+ 
			            </div>
			            <div class="counter-title">Products</div>
		          	</div>
				</div>
				<div class="col-sm-3 col-md-3">
					<div class="counter-1">
			            <div class="counter-number">
			              320+  
			            </div>
			            <div class="counter-title">Satisfied<br>Clients</div>
		          	</div>
				</div>
				<div class="col-sm-3 col-md-3">
					<div class="counter-1">
			            <div class="counter-number">
			              22+  
			            </div>
			            <div class="counter-title">Awards &amp; <br>Recognitions</div>
		          	</div>
				</div>

			</div>
		</div>
	</div> 

	<!-- WHY -->
	<div class="section why">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					
				</div>
				<div class="col-sm-6 col-md-6">

				<h3>Our Vision </h3>
					<p>To be in every household, domestically and internationally  </p> <br><br>
					 

					<h3>Our Mission</h3>
					<p>We believe that our attitude towards others determine their attitude towards us. One of the biggest reasons for our success as an Indian spices exporter is the lasting relationships we have built with our customers. We aim to honor those relationships while making new ones. </p> 
					 <br><br>
					<h3>Core values </h3>
					<p>We believe that lasting relationships can be built through honesty, open communication and transparency. We are entirely dedicated to bring the best from the farms and deliver to the customers. </p> 
					 <br><br>
					
				</div>
				<div class="col-sm-6 col-md-6">
					<div class="vidimg">
						 
						<img src="{{ url('/') }}/user/images/vission.jpg" alt="" class="img-responsive">
					</div>
				</div>
				
			</div>
		</div>
	</div>
	 
	<!-- MISSION -->
	<div class="section section-border">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<h2 class="section-heading">
						Videos
					</h2>
				</div>
			</div>

			<div class="row">
				<div class="col-sm-4 col-md-4">
					<!-- BOX 2 -->
					<div class="box-image-2 margin-bottom-30">
						<div class="image">
							<img src="{{ url('/') }}/videos/video33.jpeg" data-toggle="modal" data-target="#videoModal3">
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<!-- BOX 2 -->
					<div class="box-image-2 margin-bottom-30">
						<div class="image">
							<img src="{{ url('/') }}/videos/video22.jpeg" data-toggle="modal" data-target="#videoModal2">
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<!-- BOX 2 -->
					<div class="box-image-2 margin-bottom-30">
						<div class="image">
							<img src="{{ url('/') }}/videos/video1.jpeg" data-toggle="modal" data-target="#videoModal1">
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<!-- BOX 2 -->
					<div class="box-image-2 margin-bottom-30">
						<div class="image">
							<img src="{{ url('/') }}/videos/video4.jpeg" data-toggle="modal" data-target="#videoModal4">
						</div> 
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<!-- BOX 2 -->
					<div class="box-image-2 margin-bottom-30">
						<div class="image">
							<img src="{{ url('/') }}/videos/video55.jpeg" data-toggle="modal" data-target="#videoModal5">
						</div> 
					</div>
				</div>
				 
				
			</div>
		</div>
	</div>
     
	</div>
     <div class="modal fade" id="videoModal1" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header">
                	<h5 class="modal-title">Video Preview</h5>
                	<button type="button" class="close" data-dismiss="modal"> &times; </button>
            	</div>
				<div class="modal-body">
					<video id="modalVideo" controls class="w-100">
						<source src="{{ asset('videos/video1.mp4') }}" type="video/mp4">
                    	Your browser does not support the video tag.
                	</video>
            	</div>
        	</div>
    	</div>
	</div>

	<div class="modal fade" id="videoModal2" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header">
                	<h5 class="modal-title">Video Preview</h5>
                	<button type="button" class="close" data-dismiss="modal"> &times; </button>
            	</div>
				<div class="modal-body">
					<video id="modalVideo" controls class="w-100">
						<source src="{{ asset('videos/video2.mp4') }}" type="video/mp4">
                    	Your browser does not support the video tag.
                	</video>
            	</div>
        	</div>
    	</div>
	</div>

	<div class="modal fade" id="videoModal3" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header">
                	<h5 class="modal-title">Video Preview</h5>
                	<button type="button" class="close" data-dismiss="modal"> &times; </button>
            	</div>
				<div class="modal-body">
					<video id="modalVideo" controls class="w-100">
						<source src="{{ asset('videos/video3.mp4') }}" type="video/mp4">
                    	Your browser does not support the video tag.
                	</video>
            	</div>
        	</div>
    	</div>
	</div>

	<div class="modal fade" id="videoModal4" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header">
                	<h5 class="modal-title">Video Preview</h5>
                	<button type="button" class="close" data-dismiss="modal"> &times; </button>
            	</div>
				<div class="modal-body">
					<video id="modalVideo" controls class="w-100">
						<source src="{{ asset('videos/video4.mp4') }}" type="video/mp4">
                    	Your browser does not support the video tag.
                	</video>
            	</div>
        	</div>
    	</div>
	</div>

	<div class="modal fade" id="videoModal5" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header">
                	<h5 class="modal-title">Video Preview</h5>
                	<button type="button" class="close" data-dismiss="modal"> &times; </button>
            	</div>
				<div class="modal-body">
					<video id="modalVideo" controls class="w-100">
						<source src="{{ asset('videos/video5.mp4') }}" type="video/mp4">
                    	Your browser does not support the video tag.
                	</video>
            	</div>
        	</div>
    	</div>
	</div>
 

 <script>
document.getElementById('videoModal').addEventListener('hidden.bs.modal', function () {
    const video = document.getElementById('modalVideo');
    video.pause();
    video.currentTime = 0;
});
</script>


@include('user.footer')