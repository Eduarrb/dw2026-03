<?php require_once "../../resources/config.php"; ?>

<?php include VIEW_ADMIN_LAYOUT . DS . "head.php"; ?>

	<?php include VIEW_ADMIN_LAYOUT . DS . "aside.php"; ?>
	
	<main class="admin-main">

		<?php include VIEW_ADMIN_DASHBOARD . DS . "header.php";  ?>

		<?php include VIEW_ADMIN_DASHBOARD . DS . "stats.php";  ?>

		<?php include VIEW_ADMIN_DASHBOARD . DS . "chart.php";  ?>

		<?php include VIEW_ADMIN_DASHBOARD . DS . "panel.php";  ?>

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

