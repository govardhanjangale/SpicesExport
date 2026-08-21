<!DOCTYPE html>
<html lang="zxx">
   
<head> 
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pratap Enterprises</title>

	<meta name="description" content="Pratap Enterprises">
    <meta name="keywords" content="Pratap Enterprises">
    
    <!-- <meta name="description" content="Petro - Industrial HTML Template. It is built using bootstrap 3.3.2 framework, works totally responsive, easy to customise, well commented codes and seo friendly.">
    <meta name="keywords" content="petro, industrial, oil and gas, company, manufacturing, mechanical, power and energy, engineering"> -->
    <meta name="author" content="injectortechnologies.com"> 
	
	<!-- ==============================================
	Favicons
	=============================================== -->
	<link rel="shortcut icon" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" sizes="72x72" href="{{ url('/') }}/fav.png">
	<link rel="apple-touch-icon" sizes="114x114" href="{{ url('/') }}/fav.png">
	
	<!-- ==============================================
	CSS VENDOR
	=============================================== -->
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/bootstrap.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/font-awesome.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/owl.carousel.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/owl.theme.default.min.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/vendor/magnific-popup.css') }}" />
	<link rel="stylesheet" type="text/css" href="{{ asset('user/css/style.css') }}" />


 
	
    <script type="text/javascript" src="{{ asset('user/js/vendor/modernizr.min.js') }}"></script>

</head>

<body>

	<!-- Load page -->
	<div class="animationload">
		<div class="loader"></div>
	</div>
	
	<!-- BACK TO TOP SECTION -->
	<a href="#0" class="cd-top cd-is-visible cd-fade-out">Top</a>

	<!-- HEADER -->
    <div class="header">
    	<!-- TOPBAR -->
		<div class="topbar">
			<div class="container">
				<div class="row">
					<div class="col-sm-5 col-md-6">
						<div class="topbar-left">
							<div class="welcome-text">
							Indian spices manufacturers
							</div>
						</div>
					</div>
					<div class="col-sm-7 col-md-6">
						<div class="topbar-right">
							<ul class="topbar-menu">
								<li><a href="#" title="Career">Career</a></li>
								<li><a href="#" title="Give Feedback">Give Feedback</a></li>
								<li><a href="{{ url('') }}/contact-us" title="Contact Us">Contact Us</a></li>
							</ul>
							<ul class="topbar-sosmed">
							<li>
								<a href="#"><i class="fa fa-facebook"></i></a>
							</li>
							<li>
								<a href="#"><i class="fa fa-twitter"></i></a>
							</li>
							<li>
								<a href="#"><i class="fa fa-instagram"></i></a>
							</li>
							<li>
								<a href="#"><i class="fa fa-pinterest"></i></a>
							</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- TOPBAR LOGO SECTION -->
		<div class="topbar-logo">
			<div class="container">
				

				<div class="contact-info">
					<!-- INFO 1 -->
					<div class="box-icon-1">
						<div class="icon">
							<div class="fa fa-envelope-o"></div>
						</div>
						<div class="body-content">
							<div class="heading">Email Support</div>
							pratapenterpriseshoreca@gamil.com
						</div>
					</div>
					<!-- INFO 2 -->
					<div class="box-icon-1">
						<div class="icon">
							<div class="fa fa-phone"></div>
						</div>
						<div class="body-content">
							<div class="heading">Call Support</div>
							+91 9871873507
						</div>
					</div>
					<!-- INFO 3 -->
					<a href="{{ url('/') }}/product-enquiry" title="" class="btn btn-cta pull-right">GET A QUOTE</a>

				</div>
			</div>
		</div>

		<!-- NAVBAR SECTION -->
		<div class="navbar navbar-main">
		
			<div class="container container-nav">
				<div class="rowe">
						
					<div class="navbar-header">
						<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
						</button>
						
					</div>

					<a class="navbar-brand" href="{{ url('/') }}">
						<img src="{{ url('/') }}/logo.png" alt="" width="180px"/>
					</a>

					<nav class="navbar-collapse collapse" >
						<ul class="nav navbar-nav navbar-left"style="text-align:center">
                            
							<li class="dropdown">
                                <a href="{{ url('/') }}" class="dropdown-toggle"  data-hover="dropdown" role="button">HOME </a>
							</li>
                            <li class="dropdown">
                                <a href="{{ url('/') }}/about-us" class="dropdown-toggle"class="dropdown-toggle"  data-hover="dropdown" role="button">ABOUT US </a>
							</li>
							 
							<li class="dropdown">
							  <a href="#" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" role="button" aria-haspopup="true" aria-expanded="false">OUR PRODUCTS <span class="caret"></span></a>
							  <ul class="dropdown-menu"style="background: linear-gradient(45deg, #b73a3a, #fec656) !important;">
                                    @foreach ($products as $porduct )
                                    <li><a href="{{ url('/our-products') }}/{{ $porduct->id }}">{{ $porduct->product_name }}</a></li>
                                    @endforeach
                                </ul>
							</li>

                            <li class="dropdown">
                                <a href="{{ url('/') }}/packed-products" class="dropdown-toggle"  data-hover="dropdown" role="button">OUR PACKED PRODUCTS</a>
							</li>
                            <li class="dropdown">
                                <a href="{{ url('/') }}/product-enquiry" class="dropdown-toggle"  data-hover="dropdown" role="button">ENQUIRY</a>
							</li>
                            <li class="dropdown">
                                <a href="{{ url('/') }}/contact-us" class="dropdown-toggle"  data-hover="dropdown" role="button">CONTACT US</a>
							</li>

							 <li class="dropdown">
                                <a href="{{ url('/') }}/blogs" class="dropdown-toggle"  data-hover="dropdown" role="button">BLOGS</a>
							</li>
							 

						</ul>

						<ul class="nav navbar-nav navbar-right">
							<li class="dropdown">
							  	<a href="#" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i class="fa fa-search"></i></a>
						  		<ul class="dropdown-menu">
									<li>
										<form class="navbar-form navbar-left" role="search">
										  <div class="form-group">
										    <input type="text" class="form-control" placeholder="Type and hit enter">
										  </div>
										</form>
									</li>
							  	</ul>
							</li>
						</ul>

					</nav>
						
				</div>
			</div>
	    </div>

    </div>