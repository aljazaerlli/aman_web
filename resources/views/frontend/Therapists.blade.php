<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css1/home/home.css">
    <link rel="stylesheet" href="css1/experts.css">
	<script src="{{ asset('/search.js') }}" defer></script>

    <title>experts</title>
</head>

<body>
    <div class="bar1">

        <div class="bar1_info">
            <button class="BUTTON">Back</button>
        </div>
        <div class="logo_aman">
            <img src="/images/ligo.png" alt="aman logo">

        </div>

    </div>
    <br>
    <div class="whole_wrapper">
        <div class="header">
            <h1>Talk to Arab therapists online from anywhere, at anytime.</h1>
            <p>Our 20+ bilingual experts come from different backgrounds and experience levels, and can help you manage and
                <br>overcome anxiety, depression, stress and burnout, panic attacks, social anxiety, addiction, trauma and PTSD, and many others. Regardless of who you choose to work with, your conversations are 100% confidential and judgement-free.</p>
        </div>
        <div class="group">
            <svg class="icon" aria-hidden="true" viewBox="0 0 24 24">
                <g>
                    <path d="M21.53 20.47l-3.66-3.66C19.195 15.24 20 13.214 20 11c0-4.97-4.03-9-9-9s-9 4.03-9 9 4.03 9 9 9c2.215 0 4.24-.804 5.808-2.13l3.66 3.66c.147.146.34.22.53.22s.385-.073.53-.22c.295-.293.295-.767.002-1.06zM3.5 11c0-4.135 3.365-7.5 7.5-7.5s7.5 3.365 7.5 7.5-3.365 7.5-7.5 7.5-7.5-3.365-7.5-7.5z"></path>
                </g>
            </svg>
			<form action="{{ route('experts.list') }}" method="get">
            <input id="searchInput" name= 'q' placeholder="Search" type="search" class="input">
			</form>
			 <br>
			 <div id="loader" class="loader"></div>
	
        </div>
	
        <br> 
		@if($experts->count() > 0)
		
		@foreach($experts as $expert)
        <div class="wrapper">
			
            <div class="warpper_avatar">
                <img src="{{ asset($expert->image) }}" alt="{{ $expert->name }}" />
            </div>
            <div class="wrap-card">
                <div class="first-line">
                    <div class="exprt_name">{{ $expert->name }}</div>
                    @if($expert->appointments->count() > 0)
                    <a href="{{ route('create.appointment', ['expertId' => $expert->id]) }}" class="book_now">Book session</a> @else
                    <span class="error">No appointment available</span> @endif


                </div>
                <div class="information">
                    <div class="speaks">{{ $expert->speaks }}</div>
                    <div class="rate">${{ $expert->rate }}</div>
                    <div class="years_of_experience">{{ $expert->years_of_experience }} years of experience</div>
                </div>

                <div class="specialtize">
                    @foreach($expert->specialization as $specialty)
                    <div class="specs">{{ $specialty }}</div>
                    @endforeach
                </div>
				
            </div>
        </div>

        <br> @endforeach
		@else
    <p>No results found.</p>
@endif

        <!-- <div class="wrapper">
								<div class="warpper_avatar">
									<img src="images/fahad.png" alt="expert fahad"/>
								</div>
								<div class="wrap-card">
									<div class="first-line">
										<div class="exprt_name">fahad alaiban</div>
										<button class="book_now">Book session</button>
									</div>
									<div class="information">
										<div class="speaks">Arabic , English</div>
										<div class="rate">26$</div>
										<div class="years_of_experience">3 years of experience</div>
									</div>
									<div class="specialtize">
										<div class="specs">anxiety</div>
										<div class="specs">depression</div>
										<div class="specs">trauma</div>
										<div class="specs">anger managment</div>
									</div>
								</div>
							</div>
							<div class="wrapper">
								<div class="warpper_avatar">
									<img src="images/fahad.png" alt="expert fahad"/>
								</div>
								<div class="wrap-card">
									<div class="first-line">
										<div class="exprt_name">fahad alaiban</div>
										<button class="book_now">Book session</button>
									</div>
									<div class="information">
										<div class="speaks">Arabic , English</div>
										<div class="rate">26$</div>
										<div class="years_of_experience">3 years of experience</div>
									</div>
									<div class="specialtize">
										<div class="specs">anxiety</div>
										<div class="specs">depression</div>
										<div class="specs">trauma</div>
										<div class="specs">anger managment</div>
									</div>
								</div>
							</div>
							<div class="wrapper">
								<div class="warpper_avatar">
									<img src="images/fahad.png" alt="expert fahad"/>
								</div>
								<div class="wrap-card">
									<div class="first-line">
										<div class="exprt_name">fahad alaiban</div>
										<button class="book_now">Book session</button>
									</div>
									<div class="information">
										<div class="speaks">Arabic , English</div>
										<div class="rate">26$</div>
										<div class="years_of_experience">3 years of experience</div>
									</div>
									<div class="specialtize">
										<div class="specs">anxiety</div>
										<div class="specs">depression</div>
										<div class="specs">trauma</div>
										<div class="specs">anger managment</div>
									</div>
								</div>
							</div>
							<div class="wrapper">
								<div class="warpper_avatar">
									<img src="images/fahad.png" alt="expert fahad"/>
								</div>
								<div class="wrap-card">
									<div class="first-line">
										<div class="exprt_name">mohammed shaban</div>
										<button class="book_now">Book session</button>
									</div>
									<div class="information">
										<div class="speaks">Arabic , English</div>
										<div class="rate">26$</div>
										<div class="years_of_experience">3 years of experience</div>
									</div>
									<div class="specialtize">
										<div class="specs">anxiety</div>
										<div class="specs">depression</div>
										<div class="specs">cancer</div>
										<div class="specs">couples</div>
										<div class="specs">trauma</div>
										<br>
											<div class="specs">trauma</div>
										</div>
									</div>
								</div>
								-->
    </div>
</body>

</html>