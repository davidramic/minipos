<?php 
include "header.php"; 
include "db.php"; 
?>

<?php
// =====================
// OSNOVNE STATISTIKE
// =====================

// Ukupan promet
$result1 = $conn->query("SELECT SUM(total_price) as ukupno FROM sales");
$promet = $result1->fetch_assoc()['ukupno'] ?? 0;

// Broj proizvoda
$result2 = $conn->query("SELECT COUNT(*) as broj FROM products");
$proizvodi = $result2->fetch_assoc()['broj'] ?? 0;

// Broj prodaja
$result3 = $conn->query("SELECT COUNT(*) as broj FROM sales");
$prodaje = $result3->fetch_assoc()['broj'] ?? 0;


// =====================
// MJESEČNI PROMET
// =====================

$monthQuery = $conn->query("
    SELECT SUM(total_price) as mjesecni_promet
    FROM sales
    WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
    AND YEAR(created_at) = YEAR(CURRENT_DATE())
");
$mjesecni_promet = $monthQuery->fetch_assoc()['mjesecni_promet'] ?? 0;


// =====================
// PROFIT UKUPNO
// =====================

$profitQuery = $conn->query("
    SELECT SUM((p.price - p.nabavna_cijena) * s.quantity) as profit
    FROM sales s
    JOIN products p ON s.product_id = p.id
");
$profit = $profitQuery->fetch_assoc()['profit'] ?? 0;


// =====================
// PROFIT OVAJ MJESEC
// =====================

$profitMonthQuery = $conn->query("
    SELECT SUM((p.price - p.nabavna_cijena) * s.quantity) as profit_mjesec
    FROM sales s
    JOIN products p ON s.product_id = p.id
    WHERE MONTH(s.created_at) = MONTH(CURRENT_DATE())
    AND YEAR(s.created_at) = YEAR(CURRENT_DATE())
");
$profit_mjesec = $profitMonthQuery->fetch_assoc()['profit_mjesec'] ?? 0;


// =====================
// LOW STOCK
// =====================

$lowStockQuery = $conn->query("
    SELECT name, stock 
    FROM products 
    WHERE stock < 5
");


// =====================
// CHART PODACI
// =====================

$chartQuery = $conn->query("
    SELECT DATE(created_at) as datum, SUM(total_price) as dnevni_promet
    FROM sales
    GROUP BY DATE(created_at)
    ORDER BY DATE(created_at)
");

$dates = [];
$totals = [];

while($row = $chartQuery->fetch_assoc()){
    $dates[] = $row['datum'];
    $totals[] = $row['dnevni_promet'];
}
?>

<h2>Dashboard</h2>

<div class="row mt-4">

    <div class="col-md-3">
        <div class="card bg-dark text-white p-3">
            <h6>Ukupan promet</h6>
            <h4><?= number_format($promet,2) ?> KM</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-dark text-white p-3">
            <h6>Promet ovaj mjesec</h6>
            <h4><?= number_format($mjesecni_promet,2) ?> KM</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white p-3">
            <h6>Ukupan profit</h6>
            <h4><?= number_format($profit,2) ?> KM</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white p-3">
            <h6>Profit ovaj mjesec</h6>
            <h4><?= number_format($profit_mjesec,2) ?> KM</h4>
        </div>
    </div>

</div>


<div class="row mt-4">

    <div class="col-md-6"> 
        <div class="card p-3">
            <h6>Broj proizvoda</h6>
            <h4><?= $proizvodi ?></h4>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h6>Broj prodaja</h6>
            <h4><?= $prodaje ?></h4>
        </div>
    </div>

</div>


<!-- LOW STOCK ALERT -->
<?php if($lowStockQuery->num_rows > 0): ?>
<div class="alert alert-danger mt-4">
    <strong>Low stock upozorenje:</strong><br>
    <?php while($low = $lowStockQuery->fetch_assoc()): ?>
        • <?= htmlspecialchars($low['name']) ?> (<?= $low['stock'] ?> na stanju)<br>
    <?php endwhile; ?>
</div>
<?php endif; ?>


<h4 class="mt-5">Promet po danima</h4>
<canvas id="salesChart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($dates); ?>,
        datasets: [{
            label: 'Dnevni promet (KM)',
            data: <?= json_encode($totals); ?>,
            borderWidth: 2,
            fill: false
        }]
    }
});
</script>

</div>
</body>
</html>