<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<link type="text/css" rel="stylesheet" href="bima-assets/css/materialize.min.css"  media="screen,projection"/>
	<link type="text/css" rel="stylesheet" href="bima-assets/css/style.css"  media="screen,projection"/>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0-beta/css/materialize.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
	<link href="https://fonts.googleapis.com/css2?family=Domine:wght@500&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400&display=swap" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="bima-assets/slick-master/slick/slick-theme.css">
	<link rel="stylesheet" type="text/css" href="bima-assets/slick-master/slick/slick.css">
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
	<script src="https://kit.fontawesome.com/25106969d6.js" crossorigin="anonymous"></script> 
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<title>Furniture</title>
</head>
<body>
	<section class="search-container">
		<div class="container">
			<form action="/search" method="post">
				<div class="row">
					<div class="col s10">
						<input type="search" name="s" class="form-control" placeholder="Cari Ketik Disini...">
					</div>
					<div class="col s2">
						<button type="submit" class="btn"><i class="material-icons">search</i></button>
					</div>
				</div>
			</form>
		</div>
	</section>
	<header>
		<nav>
			<div class="nav-wrapper">
				<div class="container">
					<a href="#" class="brand-logo center">ALAMP</a>
					<a href="#" class="sidenav-trigger" data-target="mobile-nav">
						<i class="material-icons">menu</i>
					</a>
					<ul id="nav-mobile" class="left hide-on-med-and-down">
						<li><a href="sass.html">home</a></li>
						<li><a href="badges.html">product</a></li>
						<li><a href="collapsible.html">blog</a></li>
						<li><a href="collapsible.html">contact</a></li>
					</ul>
					<div class="icon-nav right">
						<a href="javascript:;" onclick="open_search()"><img src="bima-assets/img/search.png"></a>
						<img class="img-user" src="bima-assets/img/user.png">
						<img class="img-heart" src="bima-assets/img/heart.png">
						<img class="img-shop" src="bima-assets/img/shopping-bag.png">
					</div>
				</div>
			</div>
		</nav>	
		<ul class="sidenav" id="mobile-nav">
			<li><a href="sass.html">home</a></li>
			<li><a href="badges.html">product</a></li>
			<li><a href="collapsible.html">blog</a></li>
			<li><a href="collapsible.html">contact</a></li>
			<li><a href="badges.html"><img src="bima-assets/img/user.png"></a></li>
			<li><a href="collapsible.html"><img src="bima-assets/img/heart.png"></a></li>
			<li><a href="collapsible.html"><img src="bima-assets/img/shopping-bag.png"></a></li>
		</ul>
	</header>
	<script type="text/javascript" src="bima-assets/js/materialize.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>       
	<script type="text/javascript" src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0-beta/js/materialize.min.js"></script>
	<script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
	<script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
	<script>
		$(document).ready(function(){
			$('.sidenav').sidenav();
		});
		function open_search(){
			$('.search-container').animate({
				top: 0
			}, 300);
			$('header').animate({
				marginTop: '56px'
			}, 300);
			$('header nav.nav-desktop').animate({
				top: '56px'
			}, 300);
			$('.search-container input').focus();

		}
		$(document).ready(function(){
			$('.slider-nav').slick({
				slidesToShow: 1,
				slidesToScroll: 1,
				arrows: false,
				fade: true,
				asNavFor: '.slider-for'
			});
			$('.slider-for').slick({
				slidesToShow: 3,
				slidesToScroll: 1,
				asNavFor: '.slider-nav',
				dots: false,
				arrows: false,
				centerMode: true,
				focusOnSelect: true,
			});
		});
		$(document).ready(function(){

			$('.alert button').click(function(){
				$(this).parent().remove();
			})

			$('.search-container input').on('blur',function(){
				$('.search-container').animate({
					top: '-56px'
				}, 200);
				$('header').animate({
					marginTop: 0
				}, 200);
				$('header nav.nav-desktop').animate({
					top: 0
				}, 300);
			});


			var didScroll;
			var lastScrollTop = 0;
			var delta = 5;
			var navbarHeight = $('header').height();

			$(window).scroll(function(event){
				didScroll = true;
			});

			setInterval(function() {
				if (didScroll) {
					hasScrolled();
					didScroll = false;
				}
			}, 250);

			function hasScrolled() {
				var st = $(this).scrollTop();

            // Make sure they scroll more than delta
            if(Math.abs(lastScrollTop - st) <= delta)
            	return;

            // If they scrolled down and are past the navbar, add class .nav-up.
            // This is necessary so you never see what is "behind" the navbar.
            if (st > navbarHeight){
                // Scroll Down
                $('.nav-desktop').removeClass('nav-down').addClass('nav-up');
            } else {
                // Scroll Up
                if(st + $(window).height() < $(document).height()) {
                	$('.nav-desktop').removeClass('nav-up').addClass('nav-down');
                }
            }

            lastScrollTop = st;
        }

    })
		$(document).ready(function() {
			$('.minus').click(function () {
				var $input = $(this).parent().find('input');
				var count = parseInt($input.val()) - 1;
				count = count < 1 ? 1 : count;
				$input.val(count);
				$input.change();
				return false;
			});
			$('.plus').click(function () {
				var $input = $(this).parent().find('input');
				$input.val(parseInt($input.val()) + 1);
				$input.change();
				return false;
			});
		});
		$(document).ready(function(){
			$('.thing').slick({
				dots: true,
				arrows: false,
				autoplay: true,
				autoplaySpeed: 3000
			});
		});
		$(document).ready(function(){
			$('.slide-user').slick({
				dots: false,
				arrows: false,
				autoplay: true,
				autoplaySpeed: 2000
			});
		});
		$(document).ready(function(){
			$('.responsive').slick({
				dots: false,
				arrows: false,
				autoplay: true,
				slidesToShow: 5,
				autoplaySpeed: 2000,
				responsive: [
				{
					breakpoint: 1024,
					settings: {
						slidesToShow: 3,
						slidesToScroll: 1
					}
				},
				{
					breakpoint: 600,
					settings: {
						slidesToShow: 2,
						slidesToScroll: 1
					}
				},
				{
					breakpoint: 480,
					settings: {
						slidesToShow: 2,
						slidesToScroll: 1
					}
				}

				]
			});
		});
	</script>
