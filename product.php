<?php include('header.php')?>
<div class="filter-button-responsive hide-on-large-only" onclick="$('body').addClass('fixed-screen'); $('.filter-content').removeClass('hide-on-med-and-down');$('.filter-content .btn-cancel').show();$(this).hide();"> <i class="fa fa-filter"></i> Filter</div>
<main>
	<div class="product-top">
		<img src="bima-assets/img/top-product.png">
		<div class="content">
			<h1>Product</h1>
			<div class="link-page">
				<a href=""><span class="home">Home</span></a><span>></span><a href=""><span class="page-now">Product</span></a>
			</div>
		</div>
	</div>

	<div class="container">
		<div class="row">

			<div class="col l3 m3 s12">
				<aside class="filter-content hide-on-med-and-down">

					<div class="categories">
						<h2>Categories</h2>
						<ul>
							<a href=""><li>Indoor Lighting</li></a>
							<a href=""><li>Outdoor Lighting</li></a>
							<a href=""><li>Decorative Lighting</li></a>
							<a href=""><li>Smart Lightning</li></a>
							<a href=""><li>Table Lightning</li></a>
						</ul>
					</div>
					<div class="row"> 
						<div class="col l12 m5 s8"> 
							<div class="color-option">
								<h2>Color Option</h2>
								<a href=""><i class="material-icons red">lens</i></a>
								<a href=""><i class="material-icons orange">lens</i></a>
								<a href=""><i class="material-icons green">lens</i></a>
								<a href=""><i class="material-icons purple">lens</i></a>
								<a href=""><i class="material-icons black">lens</i></a>
								<a href=""><i class="material-icons blue">lens</i></a>
								<a href=""><i class="material-icons brown">lens</i></a>
								<a href=""><i class="material-icons grey">lens</i></a>
								<a href=""><i class="material-icons light-blue">lens</i></a>
								<a href=""><i class="material-icons purple">lens</i></a>
								<a href=""><i class="material-icons dark-red">lens</i></a>
							</div>
						</div>
					</div>
					<div class="size-option">
						<h2>Size Option</h2>
						<a href=""><span>Small</span></a>
						<a href=""><span>Medium</span></a>
						<a href=""><span>Large</span></a>
					</div>

					<div class="price-filter">
						<h2>Price Filter</h2>
						<ul>
							<a href=""><li>$10 - $20</li></a>
							<a href=""><li>$20 - $30</li></a>
							<a href=""><li>$30 - $50</li></a>
							<a href=""><li>$50 - $100</li></a>
						</ul>
					</div>

					<div class="row"> 
						<div class="col l12 m5 s8"> 
							<div class="tags">
								<h2>Tags</h2>
								<a href=""><span>$10 - $20</span></a>
								<a href=""><span>$20 - $30</span></a>
								<a href=""><span>$30 - $50</span></a>
								<a href=""><span>Black</span></a>
								<a href=""><span>Almond</span></a>
								<a href=""><span>Charheuse</span></a>
								<a href=""><span>Copper</span></a>
								<a href=""><span>Grey</span></a>
								<a href=""><span>Ivory</span></a>
								<a href=""><span>Light</span></a>
								<a href=""><span>Yellow</span></a>
								<a href=""><span>Medium</span></a>
								<a href=""><span>Mint</span></a>
								<a href=""><span>Slate Gray</span></a>
								<a href=""><span>Tan</span></a>
								<a href=""><span>White</span></a>
								<a href=""><span>Small</span></a>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="grid-example col l12 m5 s8">
							<div class="filter-button">
								<button type="submit" class="btn btn-warning full-width">Filter</button>
								<button type="button" id="button-cancel" class="btn-cancel full-width btn btn-default" onclick="$('body').removeClass('fixed-screen'); $('.filter-content').addClass('hide-on-med-and-down');$('.filter-content .btn-cancel').hide();$('.filter-button-responsive').show();">Cancel</button>
							</form>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col l12 m5 s8">
						<div class="sale">
							<img src="bima-assets/img/img-aside.png">
							<div class="sale-content">
								<h3>Abstract Pendant</h3>
								<p>SALE 20%</p>
								<span>SHOP NOW</span>
							</div>
						</div>
					</div>
				</div>

			</aside>
		</div>
		<div class="col l9 m12 s12">
			<div class="fitur">
				<div class="row">
					<div class="col l6 m6 s6">
						<a href="">
							<div class="filter">
								<img src="bima-assets/img/filter.png">
								<span>FILTER</span>
							</div>
						</a>
					</div>
					<div class="col l6 m6 s6">
						<div class="featured">
							<a href=""><i class="material-icons">apps</i></a>
							<select class="browser-default">
								<option value="" disabled selected>FEATURED</option>
								<option value="1">Option 1</option>
								<option value="2">Option 2</option>
								<option value="3">Option 3</option>
							</select>
						</div>
					</div>
				</div>
			</div>
			<div class="best-seller">
				<div class="container">
					<div class="row">
						<div class="col l4 m6 s6">
							<div class="product">
								<div class="thumbnail">
									<img src="bima-assets/img/product1.png">
									<div class="sale">
										<span>SALE</span>
									</div>
								</div>
								<div class="content">
									<h3>Audrey Dinnerware Set</h3>
									<span>$145.00</span>
								</div>
							</div>
						</div>
						<div class="col l4 m6 s6">
							<div class="product">
								<div class="thumbnail">
									<img src="bima-assets/img/product2.png">
								</div>
								<div class="content">
									<h3>Serving Plater</h3>
									<span>$25.00</span>
								</div>
							</div>
						</div>
						<div class="col l4 m6 s6">
							<div class="product">
								<div class="thumbnail">
									<img src="bima-assets/img/product3.png">
									<div class="sale">
										<span>SALE</span>
									</div>
								</div>
								<div class="content">
									<h3>Bud Vase</h3>
									<span>$25.00</span>
								</div>
							</div>
						</div>
						<div class="col l4 m6 s6">
							<div class="product">
								<div class="thumbnail">
									<img src="bima-assets/img/product4.png">
								</div>
								<div class="content">
									<h3>Container with Wodden Lid</h3>
									<span>$33.00</span>
								</div>
							</div>
						</div>
						<div class="col l4 m6 s6">
							<div class="product">
								<div class="thumbnail">
									<img src="bima-assets/img/product5.png">
								</div>
								<div class="content">
									<h3>Box and Stopper vase</h3>
									<span>$145.00</span>
								</div>
							</div>
						</div>
						<div class="col l4 m6 s6">
							<div class="product">
								<div class="thumbnail">
									<img src="bima-assets/img/product6.png">
									<div class="sale">
										<span>SALE</span>
									</div>
								</div>
								<div class="content">
									<h3>Neck Vase</h3>
									<span>$25.00</span>
								</div>
							</div>
						</div>
						<div class="col l4 m6 s6">
							<div class="product">
								<div class="thumbnail">
									<img src="bima-assets/img/product7.png">
								</div>
								<div class="content">
									<h3>Ripple Vase</h3>
									<span>$25.00</span>
								</div>
							</div>
						</div>
						<div class="col l4 m6 s6">
							<div class="product">
								<div class="thumbnail">
									<img src="bima-assets/img/product8.png">
								</div>
								<div class="content">
									<h3>Millamin Plate</h3>
									<span>$33.00</span>
								</div>
							</div>
						</div>
						<div class="col l4 m6 s6">
							<div class="product">
								<div class="thumbnail">
									<img src="bima-assets/img/product2.png">
								</div>
								<div class="content">
									<h3>Millamin Plate</h3>
									<span>$33.00</span>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
			<ul class="pagination">
				<li class="active"><a href="#!">1</a></li>
				<li class="waves-effect"><a class="next-page" href="#!">2</a></li>
				<li class="waves-effect"><a class="next-page" href="#!">></a></li>
			</ul>
		</div>
	</div>
</div>
</main>
<?php include('footer.php')?>