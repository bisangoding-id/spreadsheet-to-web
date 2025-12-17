<?php
$apiKey  = "****"; //sesuaikan dari google consloe
$sheetId = "*****"; //sesuaikan dari ID URL spreadsheet
$range   = "Sheet1!A1:G501";

$url  = "https://sheets.googleapis.com/v4/spreadsheets/$sheetId/values/$range?key=$apiKey";
$data = json_decode(file_get_contents($url), true);
$rows = $data["values"] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables Bootstrap 5 -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        body { min-height: 100vh; }
        .sidebar { width: 250px; min-height: 100vh; }
        .sidebar a { text-decoration: none; }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar bg-dark text-white p-3">
        <h5 class="text-center mb-4">ADMIN PANEL</h5>
        <ul class="nav nav-pills flex-column gap-2">
            <li class="nav-item">
                <a class="nav-link active" href="#">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="#">Data Sheets</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-danger" href="#">Logout</a>
            </li>
        </ul>
    </div>

    <!-- MAIN -->
    <div class="flex-grow-1">

        <!-- NAVBAR -->
        <nav class="navbar navbar-light bg-white shadow-sm px-4">
            <span class="navbar-brand fw-semibold">Dashboard Google Sheets</span>
            <span class="text-muted">Admin</span>
        </nav>

        <!-- CONTENT -->
        <div class="container-fluid p-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h5 class="mb-3 fw-semibold">Data Google Sheets</h5>

                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered table-hover align-middle w-100">
                            <thead class="table-primary text-center text-uppercase">
                                <tr>
                                    <?php foreach ($rows[0] as $header): ?>
                                        <th><?= htmlspecialchars($header) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 1; $i < count($rows); $i++): ?>
                                    <tr>
                                        <?php foreach ($rows[$i] as $col): ?>
                                            <td><?= htmlspecialchars($col) ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#datatable').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50, 100],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            paginate: {
                previous: "‹",
                next: "›"
            }
        }
    });
});
</script>

</body>
</html>
