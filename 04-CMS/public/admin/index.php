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
          <div class="panel stat">
            <span class="stat__label">Ventas del mes</span
            ><strong class="stat__value">S/ 8,450</strong>
          </div>
          <div class="panel stat">
            <span class="stat__label">Pedidos</span
            ><strong class="stat__value">128</strong>
          </div>
          <div class="panel stat">
            <span class="stat__label">Clientes</span
            ><strong class="stat__value">86</strong>
          </div>
          <div class="panel stat">
            <span class="stat__label">Productos</span
            ><strong class="stat__value">24</strong>
          </div>
        </section>
        <section class="panel chart-card">
          <div class="chart-card__header">
            <div>
              <h2 class="panel__title">Ventas por mes</h2>
              <p class="chart-card__description">
                Evolución de las ventas acumuladas durante el año.
              </p>
            </div>
            <span class="badge">2026</span>
          </div>
          <div class="chart-card__canvas">
            <canvas
              id="salesChart"
              role="img"
              aria-label="Gráfico de ventas mensuales"
            ></canvas>
          </div>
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
    <script>
      const salesChart = document.getElementById("salesChart");

      new Chart(salesChart, {
        type: "line",
        data: {
          labels: [
            "Ene",
            "Feb",
            "Mar",
            "Abr",
            "May",
            "Jun",
            "Jul",
            "Ago",
            "Sep",
            "Oct",
            "Nov",
            "Dic",
          ],
          datasets: [
            {
              label: "Ventas (S/)",
              data: [
                4200, 5100, 4800, 6200, 5900, 7100, 6800, 7450, 7900, 8200,
                8450, 8450,
              ],
              borderColor: "#0961e8",
              backgroundColor: "rgba(9, 97, 232, 0.12)",
              borderWidth: 3,
              fill: true,
              tension: 0.35,
              pointRadius: 4,
              pointHoverRadius: 6,
              pointBackgroundColor: "#ffffff",
              pointBorderColor: "#0961e8",
              pointBorderWidth: 2,
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          interaction: {
            intersect: false,
            mode: "index",
          },
          plugins: {
            legend: {
              display: false,
            },
            tooltip: {
              callbacks: {
                label(context) {
                  return `S/ ${Number(context.parsed.y).toLocaleString("es-PE")}`;
                },
              },
            },
          },
          scales: {
            x: {
              grid: {
                display: false,
              },
              ticks: {
                color: "#64718a",
                font: {
                  family: "Manrope",
                },
              },
            },
            y: {
              beginAtZero: true,
              grid: {
                color: "rgba(100, 113, 138, 0.14)",
              },
              ticks: {
                color: "#64718a",
                callback(value) {
                  return `S/ ${Number(value).toLocaleString("es-PE")}`;
                },
              },
            },
          },
        },
      });
    </script>
  </body>
</html>

