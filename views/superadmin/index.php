<?php include '../../layouts/session.php'; ?>
<?php include '../../layouts/main.php'; ?>

<head>

    <title>Dashboard | Attex - Bootstrap 5 Admin & Dashboard Template</title>
    <?php include '../../layouts/title-meta.php'; ?>

    <?php
    // Set base path for assets
    $base_path = '../../';
    ?>

    <!-- Daterangepicker css -->
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/vendor/daterangepicker/daterangepicker.css">

    <!-- Vector Map css -->
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/vendor/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css">

    <?php include '../../layouts/head-css.php'; ?>
</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">

        <?php
        $base_path = '../../';
        include 'menu.php';
        ?>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <form class="d-flex">
                                        <div class="input-group">
                                            <input type="text" class="form-control shadow border-0" id="dash-daterange">
                                            <span class="input-group-text bg-primary border-primary text-white">
                                                <i class="ri-calendar-todo-fill fs-13"></i>
                                            </span>
                                        </div>
                                        <a href="javascript: void(0);" class="btn btn-primary ms-2">
                                            <i class="ri-refresh-line"></i>
                                        </a>
                                    </form>
                                </div>
                                <h4 class="page-title">Dashboard</h4>
                            </div>
                        </div>
                    </div>

                    <?php if (isset($_SESSION['login_success']) && $_SESSION['login_success']): ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-success alert-dismissible text-bg-success border-0 fade show" role="alert">
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                                    <strong>Welcome!</strong> You have successfully logged in.
                                </div>
                            </div>
                        </div>
                    <?php
                        // Clear the flag after showing
                        unset($_SESSION['login_success']);
                    endif;
                    ?>

                    <div class="row row-cols-1 row-cols-xxl-5 row-cols-lg-3 row-cols-md-2">
                        <!-- laporan barang masuk -->
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Laporan barang masuk dan keluar</h4>
                                    <div dir="ltr">
                                        <div id="grouped-bar" class="apex-charts" data-colors="#fa5c7c,#6c757d"></div>
                                    </div>
                                    <?php
                                    include_once '../../controllers/chartController.php';
                                    $chartController = new ChartController();

                                    // Fetch data
                                    $barangMasukData = $chartController->getBarangMasukData();
                                    $barangKeluarData = $chartController->getBarangKeluarData();

                                    // Prepare data arrays
                                    $months = [];
                                    $masukTotals = [];
                                    $keluarTotals = [];

                                    // Initialize months array with all 12 months
                                    for ($i = 1; $i <= 12; $i++) {
                                        $months[$i] = date('F', mktime(0, 0, 0, $i, 10));
                                        $masukTotals[$i] = 0;
                                        $keluarTotals[$i] = 0;
                                    }

                                    // Fill masuk totals
                                    foreach ($barangMasukData as $row) {
                                        $monthNum = (int)$row['month'];
                                        $masukTotals[$monthNum] = (int)$row['total'];
                                    }

                                    // Fill keluar totals
                                    foreach ($barangKeluarData as $row) {
                                        $monthNum = (int)$row['month'];
                                        $keluarTotals[$monthNum] = (int)$row['total'];
                                    }

                                    // Convert to zero-based indexed arrays for JS
                                    $months = array_values($months);
                                    $masukTotals = array_values($masukTotals);
                                    $keluarTotals = array_values($keluarTotals);
                                    ?>

                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            var options = {
                                                chart: {
                                                    height: 380,
                                                    type: 'bar',
                                                    toolbar: {
                                                        show: false
                                                    }
                                                },
                                                plotOptions: {
                                                    bar: {
                                                        horizontal: true,
                                                        dataLabels: {
                                                            position: 'top'
                                                        }
                                                    }
                                                },
                                                dataLabels: {
                                                    enabled: true,
                                                    offsetX: -6,
                                                    style: {
                                                        fontSize: '12px',
                                                        colors: ['#fff']
                                                    }
                                                },
                                                colors: ['#fa5c7c', '#6c757d'],
                                                stroke: {
                                                    show: true,
                                                    width: 1,
                                                    colors: ['#fff']
                                                },
                                                series: [{
                                                    name: 'Barang Masuk',
                                                    data: <?php echo json_encode($masukTotals); ?>
                                                }, {
                                                    name: 'Barang Keluar',
                                                    data: <?php echo json_encode($keluarTotals); ?>
                                                }],
                                                xaxis: {
                                                    categories: <?php echo json_encode($months); ?>
                                                },
                                                legend: {
                                                    offsetY: 5
                                                },
                                                states: {
                                                    hover: {
                                                        filter: 'none'
                                                    }
                                                },
                                                grid: {
                                                    borderColor: '#f1f3fa',
                                                    padding: {
                                                        bottom: 5
                                                    }
                                                }
                                            };

                                            var chart = new ApexCharts(document.querySelector("#grouped-bar"), options);
                                            chart.render();
                                        });
                                    </script>
                                </div>
                                <!-- end card body-->
                            </div>
                            <!-- end card -->
                        </div>
                        <!-- Analisis Tugas Karyawan -->
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Analisis Tugas Karyawan</h4>
                                    <div dir="ltr">
                                        <div id="stacked-bar" class="apex-charts" data-colors="#3e60d5,#47ad77,#fa5c7c,#6c757d,#39afd1"></div>
                                    </div>
                                    <?php
                                    // Fetch tugas karyawan analysis data
                                    $tugasData = $chartController->getTugasKaryawanAnalysisData();

                                    $statuses = [];
                                    $totals = [];

                                    foreach ($tugasData as $row) {
                                        $statuses[] = $row['status'];
                                        $totals[] = (int)$row['total'];
                                    }
                                    ?>

                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            var optionsStacked = {
                                                chart: {
                                                    height: 380,
                                                    type: 'bar',
                                                    stacked: true,
                                                    toolbar: {
                                                        show: false
                                                    }
                                                },
                                                plotOptions: {
                                                    bar: {
                                                        horizontal: true
                                                    }
                                                },
                                                colors: ['#3e60d5', '#47ad77', '#fa5c7c', '#6c757d', '#39afd1'],
                                                series: [{
                                                    name: 'Jumlah',
                                                    data: <?php echo json_encode($totals); ?>
                                                }],
                                                xaxis: {
                                                    categories: <?php echo json_encode($statuses); ?>
                                                },
                                                legend: {
                                                    position: 'top',
                                                    horizontalAlign: 'center',
                                                    offsetY: 10
                                                },
                                                grid: {
                                                    borderColor: '#f1f3fa'
                                                }
                                            };

                                            var chartStacked = new ApexCharts(document.querySelector("#stacked-bar"), optionsStacked);
                                            chartStacked.render();
                                        });
                                    </script>
                                </div>
                                <!-- end card body-->
                            </div>
                            <!-- end card -->
                        </div>
                    </div> <!-- end row -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Laporan Barang</h4>
                                    <div dir="ltr">
                                        <div id="distributed-column" class="apex-charts" data-colors="#3e60d5,#6c757d,#47ad77,#fa5c7c,#ffbc00,#39afd1,#e3eaef,#313a46"></div>
                                    </div>
                                    <?php
                                    // Fetch laporan barang data
                                    $laporanBarangData = $chartController->getLaporanBarangData();

                                    $barangNames = [];
                                    $barangTotals = [];

                                    foreach ($laporanBarangData as $row) {
                                        $barangNames[] = $row['nama_barang'];
                                        $barangTotals[] = (int)$row['total'];
                                    }
                                    ?>

                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            var optionsDistributed = {
                                                chart: {
                                                    height: 380,
                                                    type: 'bar'
                                                },
                                                plotOptions: {
                                                    bar: {
                                                        horizontal: false,
                                                        distributed: true,
                                                        dataLabels: {
                                                            position: 'top'
                                                        }
                                                    }
                                                },
                                                dataLabels: {
                                                    enabled: true,
                                                    formatter: function(val, opt) {
                                                        return val;
                                                    },
                                                    offsetY: -20,
                                                    style: {
                                                        fontSize: '12px',
                                                        colors: ['#304758']
                                                    }
                                                },
                                                series: [{
                                                    data: <?php echo json_encode($barangTotals); ?>
                                                }],
                                                colors: <?php echo json_encode(['#3e60d5', '#6c757d', '#47ad77', '#fa5c7c', '#ffbc00', '#39afd1', '#e3eaef', '#313a46']); ?>,
                                                xaxis: {
                                                    categories: <?php echo json_encode($barangNames); ?>,
                                                    position: 'bottom',
                                                    labels: {
                                                        rotate: -45,
                                                        style: {
                                                            fontSize: '12px'
                                                        }
                                                    },
                                                    tooltip: {
                                                        enabled: false
                                                    }
                                                },
                                                yaxis: {
                                                    title: {
                                                        text: 'Jumlah Stok'
                                                    },
                                                    labels: {
                                                        show: true
                                                    }
                                                },
                                                grid: {
                                                    borderColor: '#f1f3fa'
                                                },
                                                tooltip: {
                                                    theme: 'light',
                                                    x: {
                                                        show: true,
                                                        formatter: function(val) {
                                                            return val;
                                                        }
                                                    },
                                                    y: {
                                                        formatter: function(val, {
                                                            series,
                                                            seriesIndex,
                                                            dataPointIndex,
                                                            w
                                                        }) {
                                                            // Remove series name completely, only show value
                                                            return val;
                                                        }
                                                    },
                                                    marker: {
                                                        show: true
                                                    },
                                                    style: {
                                                        fontSize: '12px',
                                                        color: '#000'
                                                    },
                                                    onDatasetHover: {
                                                        style: {
                                                            color: '#000000' // Ensure label text is black on hover
                                                        }
                                                    }
                                                },
                                                legend: {
                                                    show: true,
                                                    position: 'bottom',
                                                    horizontalAlign: 'center',
                                                    markers: {
                                                        width: 12,
                                                        height: 12,
                                                        radius: 12
                                                    },
                                                    formatter: function(seriesName, opts) {
                                                        return opts.w.globals.labels[opts.seriesIndex];
                                                    }
                                                },
                                                states: {
                                                    hover: {
                                                        filter: {
                                                            type: 'none'
                                                        }
                                                    }
                                                },
                                                dataLabels: {
                                                    style: {
                                                        colors: ['#304758']
                                                    },
                                                    formatter: function(val, opts) {
                                                        if (opts.w.globals.isHovering) {
                                                            return '<span style="color:black;">' + val + '</span>';
                                                        }
                                                        return val;
                                                    }
                                                }
                                            };

                                            var chartDistributed = new ApexCharts(document.querySelector("#distributed-column"), optionsDistributed);
                                            chartDistributed.render();
                                        });
                                    </script>
                                </div>
                                <!-- end card body-->
                            </div>
                            <!-- end card -->
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mb-4">Trend Tugas Berjalan</h4>
                                    <div dir="ltr">
                                        <div id="line-chart-tugas" class="apex-charts" data-colors="#3e60d5"></div>
                                    </div>
                                    <?php
                                    $ongoingTasksData = $chartController->getOngoingTasksTrendData();

                                    $dates = [];
                                    $totals = [];

                                    foreach ($ongoingTasksData as $row) {
                                        $dates[] = $row['date'];
                                        $totals[] = (int)$row['total'];
                                    }
                                    ?>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            var optionsLineTugas = {
                                                chart: {
                                                    height: 350,
                                                    type: 'line',
                                                    zoom: {
                                                        enabled: false
                                                    }
                                                },
                                                dataLabels: {
                                                    enabled: false
                                                },
                                                stroke: {
                                                    curve: 'smooth'
                                                },
                                                series: [{
                                                    name: 'Tugas Berjalan',
                                                    data: <?php echo json_encode($totals); ?>
                                                }],
                                                xaxis: {
                                                    type: 'category',
                                                    categories: <?php echo json_encode($dates); ?>
                                                },
                                                tooltip: {
                                                    x: {
                                                        format: 'yyyy-MM-dd'
                                                    }
                                                }
                                            };

                                            var chartLineTugas = new ApexCharts(document.querySelector("#line-chart-tugas"), optionsLineTugas);
                                            chartLineTugas.render();
                                        });
                                    </script>
                                </div>
                                <!-- end card body-->
                            </div>
                            <!-- end card -->
                        </div>
                    </div>

                </div>
                <!-- container -->

            </div>
            <!-- content -->

            <?php include '../../layouts/footer.php'; ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <?php include '../../layouts/right-sidebar.php'; ?>

    <?php include '../../layouts/footer-scripts.php'; ?>
    <!-- tambahan -->

    <!-- Apex Chart js -->
    <script src="<?php echo $base_path; ?>assets/vendor/apexcharts/apexcharts.min.js"></script>


    <!-- akhir tambahan -->
    <!-- bawaan -->
    <!-- Daterangepicker js -->
    <script src="<?php echo $base_path; ?>assets/vendor/daterangepicker/moment.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/daterangepicker/daterangepicker.js"></script>

    <!-- Vector Map js -->
    <script src="<?php echo $base_path; ?>assets/vendor/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js"></script>
    <script src="<?php echo $base_path; ?>assets/vendor/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js"></script>

    <!-- Dashboard App js -->
    <script src="<?php echo $base_path; ?>assets/js/pages/demo.dashboard.js"></script>
    <!-- akhir bawaan -->
    <!-- App js -->
    <script src="<?php echo $base_path; ?>assets/js/app.min.js"></script>

</body>

</html>