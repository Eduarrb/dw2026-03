<?php require_once "../resources/config.php"; ?>

<?php include VIEW_LAND_LAYOUT . DS . "head.php"; ?>
		<nav class="nav">
			<div class="nav__container container pl-2 pr-2">
				<div class="nav__container__logoBox">
					<img src="img/logo.webp" alt="MobiKit Logo" class="nav__container__logoBox--img" />
				</div>
				<div class="nav__container__menu">
					<a href="#" class="nav__container__menu--link active">Inicio</a>
					<a href="#" class="nav__container__menu--link">Productos</a>
					<a href="#" class="nav__container__menu--link">Contacto</a>
				</div>
				<div class="nav__container__iconMenu">
					<i class="fa-solid fa-bars"></i>
				</div>
				<div class="nav__container__iconBox">
					<i class="fa-solid fa-cart-shopping nav__container__iconBox--icon"></i>
					<span class="nav__container__iconBox--num">3</span>
				</div>
			</div>
		</nav>
		<header class="header">
			<div class="header__container container pl-4 pr-4 pt-10 pb-10">
				<h2 class="header__container--titulo">Accesorios que <br />protegen tu estilo</h2>
				<p class="header__container--parrafo mt-3 mb-3">Lorem ipsum dolor sit amet consectetur adipisicing elit. <br />Neque tempore asperiores quas odio nisi, cum laudantium.</p>
				<a href="#" class="btn btn-secondary">Contactanos</a>
			</div>
		</header>
		<section class="productos">
			<div class="productos__container container pl-4 pr-4 pt-3 pb-3">
				<article class="productos__container__card">
					<div class="productos__container__card__imgBox">
						<img src="img/funda.webp" alt="Funda" />
					</div>
					<div class="productos__container__card__data">
						<h3 class="productos__container__card__data--titulo">funda de silicona premium</h3>
						<p class="productos__container__card__data--precio">S/ 20.00</p>
						<a href="#" class="btn btn-compra"> ver producto <i class="fa-solid fa-arrow-right-long"></i> </a>
					</div>
				</article>
				<article class="productos__container__card">
					<div class="productos__container__card__imgBox">
						<img src="img/funda.webp" alt="Funda" />
					</div>
					<div class="productos__container__card__data">
						<h3 class="productos__container__card__data--titulo">funda de silicona premium</h3>
						<p class="productos__container__card__data--precio">S/ 20.00</p>
						<a href="#" class="btn btn-compra"> ver producto <i class="fa-solid fa-arrow-right-long"></i> </a>
					</div>
				</article>
				<article class="productos__container__card">
					<div class="productos__container__card__imgBox">
						<img src="img/funda.webp" alt="Funda" />
					</div>
					<div class="productos__container__card__data">
						<h3 class="productos__container__card__data--titulo">funda de silicona premium</h3>
						<p class="productos__container__card__data--precio">S/ 20.00</p>
						<a href="#" class="btn btn-compra"> ver producto <i class="fa-solid fa-arrow-right-long"></i> </a>
					</div>
				</article>
				<article class="productos__container__card">
					<div class="productos__container__card__imgBox">
						<img src="img/funda.webp" alt="Funda" />
					</div>
					<div class="productos__container__card__data">
						<h3 class="productos__container__card__data--titulo">funda de silicona premium</h3>
						<p class="productos__container__card__data--precio">S/ 20.00</p>
						<a href="#" class="btn btn-compra"> ver producto <i class="fa-solid fa-arrow-right-long"></i> </a>
					</div>
				</article>
			</div>
		</section>
		<footer class="footer">
			<div class="footer__container container pt-3 pb-3">
				<div class="footer__container__box">
					<img src="img/logo.png" alt="Logo" />
					<p>Aceesorios móviles de calidad para tu día a día</p>
				</div>
				<div class="footer__container__box">
					<h4 class="footer__container__box--titulo">Enlaces</h4>
					<div class="footer__container__box__cajaEnlaces">
						<a href="#">Inicio</a>
						<a href="#">Productos</a>
						<a href="#">Contacto</a>
					</div>
				</div>
				<div class="footer__container__box">
					<h4 class="footer__container__box--titulo">Contacto</h4>
					<div class="footer__container__box__cajaEnlaces">
						<a href="#"> <i class="fa-regular fa-envelope"></i> hola@mobikit.com </a>
						<a href="#"> <i class="fa-solid fa-phone"></i> +51 963258741 </a>
						<a href="#"> <i class="fa-solid fa-location-dot"></i> Lima, Perú </a>
					</div>
				</div>
				<div class="footer__container__box">
					<h4 class="footer__container__box--titulo">Siguenos</h4>
					<div class="footer__container__box__redes">
						<a href="#"><i class="fa-brands fa-instagram"></i></a>
						<a href="#"><i class="fa-brands fa-facebook-f"></i></a>
						<a href="#"><i class="fa-brands fa-youtube"></i></a>
					</div>
				</div>
			</div>
		</footer>
		<script src="js/app.js"></script>
	</body>
</html>
