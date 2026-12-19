<?php require_once "../resources/config.php"; ?>

<?php include VIEW_LAND_LAYOUT . DS . "head.php"; ?>
	
		<?php include VIEW_LAND_LAYOUT . DS . "nav.php"; ?>
		
		<?php $url = getURL(); ?>

		<?php if($url === "/" || $url === "/index.php"): ?>
		
			<?php include VIEW_LAND_HOME . DS . "header.php"; ?>
				
			<?php include VIEW_LAND_HOME . DS . "productos.php"; ?>

		<?php elseif($url === "/productos") : ?>

			<?php include VIEW_LAND_PRODUCTOS . DS . "productos.php"; ?>

		<?php endif; ?>
		
		<?php include VIEW_LAND_LAYOUT . DS . "footer.php"; ?>