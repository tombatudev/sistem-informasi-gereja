<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Gereja</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fb;
        }
        .sidebar {
            height: 100vh;
            background: #1e293b;
            color: white;
        }
        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }
        .sidebar a:hover {
            background: #334155;
            color: white;
        }
        .card-box {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <h4 class="text-center py-3">SIGEREJA</h4>
            <a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="#"><i class="bi bi-people"></i> Jemaat</a>
            <a href="#"><i class="bi bi-calendar-event"></i> Ibadah</a>
            <a href="#"><i class="bi bi-cash-stack"></i> Keuangan</a>
            <a href="#"><i class="bi bi-person-badge"></i> Pelayanan</a>
            <a href="#"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10">

            <!-- Navbar -->
            <nav class="navbar navbar-light bg-white shadow-sm mb-4">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h5">Dashboard Admin</span>
                    <span>Halo, Admin 👋</span>
                </div>
            </nav>

            <!-- Cards -->
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card card-box p-3">
                        <h6>Total Jemaat</h6>
                        <h3>1,250</h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-box p-3">
                        <h6>Ibadah Minggu Ini</h6>
                        <h3>5</h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-box p-3">
                        <h6>Pemasukan</h6>
                        <h3>Rp 12jt</h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-box p-3">
                        <h6>Pelayan Aktif</h6>
                        <h3>45</h3>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="card mt-4 card-box">
                <div class="card-header bg-white">
                    Data Jemaat Terbaru
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>No HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>John Doe</td>
                                <td>Manado</td>
                                <td>08123456789</td>
                                <td>
                                    <button class="btn btn-sm btn-primary">Edit</button>
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
