<div class="section info overlap-bottom" style="margin-top:0px;">
		<div class="container">
			<div class="row">
				
				<div class="col-sm-4 col-md-4">
					<!-- BOX 1 -->
					<div class="box-icon-4">
						<div class="icon"><i class="fa fa-phone"></i></div>
						<div class="body-content">
							<div class="heading">CALL US NOW</div> 
							Mobile: +91 9871873507
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<!-- BOX 2 -->
					<div class="box-icon-4">
						<div class="icon"><i class="fa fa-map-marker"></i></div>
						<div class="body-content">
							<div class="heading">COME VISIT US</div>
							Sr. No-692/3, shop no 14, Suryaprakash housing society , gultekadi market yard , Pune, Maharashtra ,India
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<!-- BOX 3 -->
					<div class="box-icon-4">
						<div class="icon"><i class="fa fa-envelope"></i></div>
						<div class="body-content">
							<div class="heading">SEND US A MESSAGE</div>
							General: pratapenterpriseshoreca@gamil.com 
						</div>
					</div>
				</div>
				
			</div>

		</div>
	</div>
	<!-- FOOTER SECTION -->
	<div class="footer">
		
		<div class="container">
			
			<div class="row">
				<div class="col-sm-3 col-md-3">
					<div class="footer-item">
						<img src="{{ url('/') }}/logo.png" alt="logo bottom" class="logo-bottom">
						<p>With this thought, we are committed to delivering clean, reliable and authentic spices to homes and businesses worldwide accross the Globe. </p>
						<div class="footer-sosmed">
							<a href="#" title="">
								<div class="item">
									<i class="fa fa-facebook"></i>
								</div>
							</a>
							<a href="#" title="">
								<div class="item">
									<i class="fa fa-twitter"></i>
								</div>
							</a>
							<a href="#" title="">
								<div class="item">
									<i class="fa fa-instagram"></i>
								</div>
							</a>
							<a href="#" title="">
								<div class="item">
									<i class="fa fa-pinterest"></i>
								</div>
							</a> 
						</div>
					</div>
				</div>
				 

				<div class="col-sm-3 col-md-3">
					<div class="footer-item">
						<div class="footer-title">
							Our Products
						</div>
						<ul class="list">
							@foreach ($products as $porduct )
                                    <li><a href="{{ url('/our-products') }}/{{ $porduct->id }}">{{ $porduct->product_name }}</a></li>
                                    @endforeach
							 
						</ul>
					</div>
				</div>
				<div class="col-sm-3 col-md-3">
					<div class="footer-item">
						<div class="footer-title">
							usefull links
						</div>
						<ul class="list">
							<li><a href="{{ url('/') }}" title="">Home</a></li>
							<li><a href="#" title="">About us</a></li>
							<li><a href="#" title="">Our Products</a></li>
							<li><a href="#" title="">Our Packed Products</a></li>
							<li><a href="#" title="">Enquiry</a></li>
							<li><a href="#" title="">Contact Us</a></li>
						</ul>
					</div>
				</div>
				<div class="col-sm-3 col-md-3">
					<div class="footer-item">
						<div class="footer-title">
							Subscribe
						</div>
						<p>Get Updated news,offer and new update.</p>
						<form action="#" class="footer-subscribe">
			              <input type="email" name="EMAIL" class="form-control" placeholder="enter your email">
			              <input id="p_submit" type="submit" value="send">
			              <label for="p_submit"><i class="fa fa-envelope"></i></label>
			              <p>Get latest updates and offers.</p>
			            </form>
					</div>
				</div>
			</div>
		</div>
		
		<div class="fcopy">
			<div class="container">
				<div class="row">
					<div class="col-sm-12 col-md-6">
						<p class="ftex">&copy; {{ date('Y') }} Pratap Enterprises - All Rights Reserved</p> 
					</div>

					<div class="col-sm-12 col-md-6">
						<p class="ftex">&copy; Design and developed by - Injector Technologies</p> 
					</div>
				</div>
			</div>
		</div>
		
	</div>
	
	<!-- JS VENDOR -->
	<script type="text/javascript" src="{{ asset('user/js/vendor/jquery.min.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/bootstrap.min.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/jquery.superslides.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/owl.carousel.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/bootstrap-hover-dropdown.min.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/jquery.magnific-popup.min.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/easings.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/isotope.pkgd.min.js')}}"></script>

	<!-- sendmail -->
	<script type="text/javascript" src="{{ asset('user/js/vendor/validator.min.js')}}"></script>
	<script type="text/javascript" src="{{ asset('user/js/vendor/form-scripts.js')}}"></script>
	
	<script type='text/javascript' src='https://maps.google.com/maps/api/js?sensor=false&amp;ver=4.1.5'></script>

	<script type="text/javascript" src="{{ asset('user/js/script.js')}}"></script>

		
</body>

<!-- Mirrored from rudhisasmito.com/demo/petro/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 12 Jul 2019 07:35:55 GMT -->
</html>