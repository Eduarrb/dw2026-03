<nav class="nav">
    <div class="nav__container container pl-2 pr-2">
        <div class="nav__container__logoBox">
            <?php $url = getURL(); ?>

            <?php if($url === '/auth/register' || $url === '/auth/login' || $url === '/auth/forgot') : ?>
                <img src="../img/logo.webp" alt="MobiKit Logo" class="nav__container__logoBox--img" />
            <?php else : ?>
                <img src="img/logo.webp" alt="MobiKit Logo" class="nav__container__logoBox--img" />
            <?php endif; ?>
        </div>
        <div class="nav__container__menu">
            <?php if($url === '/auth/register' || $url === '/auth/login' || $url === '/auth/forgot') : ?>
                <a href="../" class="nav__container__menu--link active">Inicio</a>
            <?php else : ?>
                <a href="./" class="nav__container__menu--link active">Inicio</a>
            <?php endif; ?>
            <a href="/productos" class="nav__container__menu--link">Productos</a>
            <a href="/contacto" class="nav__container__menu--link">Contacto</a>
        </div>
        <div class="nav__container__iconMenu">
            <i class="fa-solid fa-bars"></i>
        </div>
        <a href="/cart" class="nav__container__iconBox">
            <i class="fa-solid fa-cart-shopping nav__container__iconBox--icon"></i>
            <span class="nav__container__iconBox--num">3</span>
        </a>
    </div>
</nav>