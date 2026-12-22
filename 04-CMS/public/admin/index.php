<?php require_once "../../resources/config.php"; ?>

<?php include VIEW_ADMIN_LAYOUT . DS . "head.php"; ?>

	<?php include VIEW_ADMIN_LAYOUT . DS . "aside.php"; ?>
	
	<main class="admin-main">

		<?php include VIEW_ADMIN_DASHBOARD . DS . "header.php";  ?>

		<?php include VIEW_ADMIN_DASHBOARD . DS . "stats.php";  ?>

		<?php include VIEW_ADMIN_DASHBOARD . DS . "chart.php";  ?>

		<?php include VIEW_ADMIN_DASHBOARD . DS . "panel.php";  ?>
		
		<script src="../js/chart.js"></script>
		
	</main>
    
<?php include VIEW_ADMIN_LAYOUT . DS . "footer.php"; ?>