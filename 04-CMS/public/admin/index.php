<?php require_once "../../resources/config.php"; ?>

<?php include VIEW_ADMIN_LAYOUT . DS . "head.php"; ?>

	<?php include VIEW_ADMIN_LAYOUT . DS . "aside.php"; ?>
	
			<main class="admin-main">
				<header class="page__header">
					<div>
						<h1 class="page__title">Dashboard</h1>
						<p class="page__subtitle">Resumen de tu tienda.</p>
					</div>
				</header>
				<section class="stats">
					<div class="panel stat"><span class="stat__label">Ventas del mes</span><strong class="stat__value">S/ 8,450</strong></div>
					<div class="panel stat"><span class="stat__label">Pedidos</span><strong class="stat__value">128</strong></div>
					<div class="panel stat"><span class="stat__label">Clientes</span><strong class="stat__value">86</strong></div>
					<div class="panel stat"><span class="stat__label">Productos</span><strong class="stat__value">24</strong></div>
				</section>
				<section class="panel">
					<h2 class="panel__title">Últimas compras</h2>
					<div class="table-wrap">
						<table class="table">
							<thead>
								<tr>
									<th>Pedido</th>
									<th>Cliente</th>
									<th>Total</th>
									<th>Estado</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>#MK-1028</td>
									<td>María López</td>
									<td>S/ 85.00</td>
									<td><span class="badge">Pagado</span></td>
								</tr>
								<tr>
									<td>#MK-1027</td>
									<td>Juan Pérez</td>
									<td>S/ 42.00</td>
									<td><span class="badge">Enviado</span></td>
								</tr>
							</tbody>
						</table>
					</div>
				</section>
			</main>
		</div>
	</body>
</html>
