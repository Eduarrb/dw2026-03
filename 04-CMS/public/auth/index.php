<?php require_once '../../resources/config.php'; ?>

<?php include VIEW_LAND_LAYOUT . DS . 'head.php';  ?>

<?php include VIEW_LAND_LAYOUT . DS . 'nav.php';  ?>

		<main class="page container pl-4 pr-4">

			<?php $url = getURL(); ?>

			<?php 
				if($url === '/auth/' || $url === '/auth/index.php' || $url === '/auth') {
					redirect("/auth/register");
				} 
			?>

			<?php 
				if($url === '/auth/register') {
					include VIEW_AUTH . DS . "register.php";
				}
				elseif ($url === '/auth/login') {
					include VIEW_AUTH . DS . "login.php";
				}
			?>
		</main>

<?php include VIEW_LAND_LAYOUT . DS . "footer.php"; ?>