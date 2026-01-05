<?php
include "includes/header.php";
include "../config/database.php";

/* ===============================
   SUMMARY DATA
================================ */
$totalPeserta = mysqli_num_rows(
    mysqli_query($conn, "SELECT id FROM pendaftaran_kursus")
);

$bulanIni = mysqli_num_rows(
    mysqli_query($conn, "
        SELECT id FROM pendaftaran_kursus 
        WHERE MONTH(created_at)=MONTH(CURDATE()) 
        AND YEAR(created_at)=YEAR(CURDATE())
    ")
);

/* ===============================
   PIE CHART: PESERTA PER KURSUS
================================ */
$qKursus = mysqli_query($conn, "
    SELECT kursus, COUNT(*) total 
    FROM pendaftaran_kursus 
    GROUP BY kursus
");

$kursusLabel = [];
$kursusData  = [];

while($r = mysqli_fetch_assoc($qKursus)){
    $kursusLabel[] = $r['kursus'];
    $kursusData[]  = $r['total'];
}

/* ===============================
   BAR CHART: NOV–DES 2025
================================ */
$qBulanan = mysqli_query($conn, "
    SELECT DATE_FORMAT(created_at,'%M %Y') bulan, COUNT(*) total
    FROM pendaftaran_kursus
    WHERE created_at BETWEEN '2025-11-01' AND '2025-12-31'
    GROUP BY MONTH(created_at)
");

$bulanLabel = [];
$bulanData  = [];

while($r = mysqli_fetch_assoc($qBulanan)){
    $bulanLabel[] = $r['bulan'];
    $bulanData[]  = $r['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

    <style>
        .dashboard-grid{
            display:grid;
            grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:30px;
        }
        .card{
            background:#fff;
            padding:20px;
            border-radius:14px;
            box-shadow:0 8px 20px rgba(0,0,0,.06);
        }
        .card h3{
            font-size:15px;
            color:#6c757d;
            margin-bottom:10px;
        }
        .card .value{
            font-size:32px;
            font-weight:700;
            color:#0d6efd;
        }
        .chart-grid{
            display:grid;
            grid-template-columns: repeat(auto-fit,minmax(350px,1fr));
            gap:30px;
        }
    </style>
</head>

<body>

<h2>Dashboard Admin</h2>

<!-- ================= SUMMARY CARD ================= -->
<div class="dashboard-grid">
    <div class="card">
        <h3>Total Peserta</h3>
        <div class="value"><?= $totalPeserta ?></div>
    </div>
    <div class="card">
        <h3>Peserta Bulan Ini</h3>
        <div class="value"><?= $bulanIni ?></div>
    </div>
</div>

<!-- ================= CHART ================= -->
<div class="chart-grid">
    <div class="card">
        <h3>Peserta per Kursus</h3>
        <canvas id="kursusChart"></canvas>
    </div>
    <div class="card">
        <h3>Pendaftaran 2 Bulan Terakhir</h3>
        <canvas id="bulanChart"></canvas>
    </div>
</div>

<script>
/* ===== PIE CHART ===== */
new Chart(document.getElementById('kursusChart'),{
    type:'pie',
    data:{
        labels: <?= json_encode($kursusLabel) ?>,
        datasets:[{
            data: <?= json_encode($kursusData) ?>,
            backgroundColor:['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1']
        }]
    },
    options:{
        plugins:{
            legend:{position:'bottom'},
            datalabels:{
                color:'#fff',
                font:{weight:'bold'},
                formatter:(val,ctx)=>{
                    let sum = ctx.chart.data.datasets[0].data.reduce((a,b)=>a+b,0);
                    let p = (val/sum*100).toFixed(1);
                    return val+' ('+p+'%)';
                }
            }
        }
    },
    plugins:[ChartDataLabels]
});

/* ===== BAR CHART ===== */
new Chart(document.getElementById('bulanChart'),{
    type:'bar',
    data:{
        labels: <?= json_encode($bulanLabel) ?>,
        datasets:[{
            label: 'Jumlah Pendaftar',
            data: <?= json_encode($bulanData) ?>,
            backgroundColor:'#0d6efd'
        }]
    },
    options:{
        plugins:{
            legend:{display:false},
            datalabels:{
                anchor:'end',
                align:'top',
                font:{weight:'bold'}
            }
        },
        scales:{
            y:{beginAtZero:true,ticks:{precision:0}}
        }
    },
    plugins:[ChartDataLabels]
});
</script>

</body>
</html>

<?php include "includes/footer.php"; ?>
