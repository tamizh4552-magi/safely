<?php
session_start();
include("menu/header.php");
include("tools/config/db_connection.php");

// =====================
// Fetch Dashboard Data
// =====================

// Total requests
$total_requests_sql = mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests");
if (!$total_requests_sql) die("Query Failed (total_requests): " . mysqli_error($conn));
$total_requests = mysqli_fetch_assoc($total_requests_sql)['total'];

// Pending requests
$pending_requests_sql = mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests WHERE isprint='0'");
if (!$pending_requests_sql) die("Query Failed (pending_requests): " . mysqli_error($conn));
$pending_requests = mysqli_fetch_assoc($pending_requests_sql)['total'];

// Total products
$total_products_sql = mysqli_query($conn, "SELECT COUNT(*) AS total FROM masters_product");
if (!$total_products_sql) die("Query Failed (total_products): " . mysqli_error($conn));
$total_products = mysqli_fetch_assoc($total_products_sql)['total'];

// Total users
$total_users_sql = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
if (!$total_users_sql) die("Query Failed (total_users): " . mysqli_error($conn));
$total_users = mysqli_fetch_assoc($total_users_sql)['total'];

// Requests per month for last 6 months (for chart)
$requests_chart_sql = mysqli_query($conn, "
    SELECT DATE_FORMAT(request_date,'%b %Y') AS month, COUNT(*) AS total
    FROM requests
    WHERE request_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(request_date,'%Y-%m')
    ORDER BY request_date ASC
");
if (!$requests_chart_sql) die("Query Failed (requests_chart): " . mysqli_error($conn));

$chart_labels = [];
$chart_data = [];
while($row = mysqli_fetch_assoc($requests_chart_sql)) {
    $chart_labels[] = $row['month'];
    $chart_data[] = $row['total'];
}

// Requests per user (for chart)
$requests_user_sql = mysqli_query($conn, "
    SELECT u.username, COUNT(r.id) AS total
    FROM requests r
    LEFT JOIN users u ON r.created_by=u.id
    GROUP BY r.created_by
");
if (!$requests_user_sql) die("Query Failed (requests_user): " . mysqli_error($conn));

$user_labels = [];
$user_data = [];
while($row = mysqli_fetch_assoc($requests_user_sql)) {
    $user_labels[] = $row['username'];
    $user_data[] = $row['total'];
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<main>
<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard Overview</li>
    </ol>

    <!-- Dashboard Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">Total Requests: <?php echo $total_requests; ?></div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="report.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">Pending Requests: <?php echo $pending_requests; ?></div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="report.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-success text-white h-100">
                <div class="card-body">Total Products: <?php echo $total_products; ?></div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="product_list.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-danger text-white h-100">
                <div class="card-body">Total Users: <?php echo $total_users; ?></div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="users_list.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row">
        <div class="col-xl-6 mb-4">
            <div class="card">
                <div class="card-header"><i class="fas fa-chart-area me-1"></i>Requests per Month (Last 6 Months)</div>
                <div class="card-body">
                    <canvas id="areaChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-6 mb-4">
            <div class="card">
                <div class="card-header"><i class="fas fa-chart-bar me-1"></i>Requests per User</div>
                <div class="card-body">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
</main>

<?php include("menu/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

<script>
// Area Chart
const ctxArea = document.getElementById('areaChart').getContext('2d');
new Chart(ctxArea, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($chart_labels); ?>,
        datasets: [{
            label: 'Requests',
            data: <?php echo json_encode($chart_data); ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});

// Bar Chart
const ctxBar = document.getElementById('barChart').getContext('2d');
new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($user_labels); ?>,
        datasets: [{
            label: 'Requests',
            data: <?php echo json_encode($user_data); ?>,
            backgroundColor: 'rgba(255, 99, 132, 0.6)',
            borderColor: 'rgba(255, 99, 132, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});
</script>
