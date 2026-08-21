@include('user.header')
	<!-- BANNER -->
	<div class="section banner-page about">
		<div class="container">
			<div class="row">
				<div class="col-sm-12 col-md-12">
					<div class="title-page">Contact us</div>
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
	<div class="section contact overlap">
		<div class="container">
			<div class="row">
				<div class="col-sm-4 col-md-4 col-md-push-8">
                    <br><br><br>
					<div class="widget download">
						<a href="#" class="btn btn-secondary btn-block btn-sidebar"><span class="fa  fa-file-pdf-o"></span> Company Brochure</a>
					</div>
					<div class="widget contact-info-sidebar">
						<div class="widget-title">
							Contact Info
						</div>
						<ul class="list-info">
							<li>
								<div class="info-icon">
									<span class="fa fa-map-marker"></span>
								</div>
								<div class="info-text">Sr. No-692/3, shop no 14, Suryaprakash housing society , gultekadi market yard , Pune</div> </li>
							<li>
								<div class="info-icon">
									<span class="fa fa-phone"></span>
								</div>
								<div class="info-text">+91 9871873507</div>
							</li>
							<li>
								<div class="info-icon">
									<span class="fa fa-envelope"></span>
								</div>
								<div class="info-text">pratapenterpriseshoreca@gamil.com</div>
							</li>
							<li>
								<div class="info-icon">
									<span class="fa fa-clock-o"></span>
								</div>
								<div class="info-text">Mon - Sat 09:00 - 17:00</div>
							</li>
						</ul>
					</div> 

				</div>
				<div class="col-sm-8 col-md-8 col-md-pull-4">
					<div class="content">
					 
						<h3 class="section-heading-2">
							Get In Touch
						</h3>
						<form action="{{ route('contactForm') }}" class="form-contact"   method="post">
							@csrf
							<div class="form-group">
								<input type="text" class="form-control" id="name" name="name" placeholder="Full Name..." value="{{ old('name') }}">
								@error('name')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>
							<div class="form-group">
								<input type="email" class="form-control" id="email" name="email" placeholder="Enter Email Address..." value="{{ old('email') }}">
								@error('email')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>
                            <div class="form-group">
								<input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile No..." value="{{ old('mobile') }}">
								@error('mobile')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>

                            <div class="form-group">
								<input type="text" class="form-control" id="address" name="address" placeholder="Enter Address..." value="{{ old('address') }}">
								@error('address')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>

                            <div class="form-group">
								<input type="text" class="form-control" id="city" name="city" placeholder="Enter City Name..." value="{{ old('city') }}">
								@error('city')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>

                            <div class="form-group">
                                <select class="form-control" id="country" name="country" >
                                    <option selected disabled value="">Select Country</option>
                                    @foreach ($countries as $country )
                                        <option  value="{{ $country['name'] }}">{{ $country['name'] }} -- {{ $country['native_name'] }}</option>
                                    @endforeach
                                </select>
                                @error('country')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>

                            <div class="form-group">

                            <select class="form-control"  id="regards" name="regards">
                                <option selected disabled value="">Regarding select</option>
                                <option value="To Partner with us">To Partner with us</option>
                                <option value="To Work with us">To Work with us</option>
                                <option value="Any complaints for us">Any complaints for us</option>
                                <option value="Other">Other</option>
                            </select>
								 
								@error('regards')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>

                           

							 
                            <div class="form-group">
								 <textarea id="p_message" name="message" class="form-control" rows="6" placeholder="Write message">{{ old('message') }}</textarea>
								@error('message')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div>

							 <!-- <div class="form-group">
								 
								@error('name')
									<span style="color:red">{{ $message }}</span>
								@enderror
							</div> -->
							
							<div class="form-group">
								<!-- <div id="success"></div> -->
								<input type="submit" class="btn btn-secondary disabled" style="pointer-events: all; cursor: pointer;" value="Submit"> 
							</div>
						</form>
						<!-- <div class="margin-bottom-50"></div> -->
						 
					 </div>
				</div>

			</div>
			
		</div>
	</div>	

    <div class="maps-wraper">
		
<div class="map-container">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3783.887715368362!2d73.85814025998114!3d18.488744611160964!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c01f23cd632b%3A0x3cb3c8533a07aa8b!2sSurya%20Prakash%20Society!5e0!3m2!1sen!2sin!4v1763116364188!5m2!1sen!2sin"
        width="100%"
        height="450"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>
		</div>
	</div>
     
 

 

@include('user.footer')