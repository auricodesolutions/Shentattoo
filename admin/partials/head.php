<?php
// admin/partials/head.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle ?? "Admin") ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
  <style>
    body { background:#0b0b0d; color:#fff; }
    .card { background:#0f0f12; border:1px solid #2a2a33; }
    .table { --bs-table-bg: #0f0f12; }
    .sidebar {
      width: 260px; min-height: 100vh;
      background: #0f0f12; border-right: 1px solid #2a2a33;
      position: sticky; top: 0;
    }
    .side-link { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:10px; color:#cfcfe6; text-decoration:none; }
    .side-link:hover { background:#17171d; color:#fff; }
    .side-link.active { background:#ffd54a; color:#111; font-weight:800; }
    .pill { background:#17171d; border:1px solid #2a2a33; padding:2px 10px; border-radius:999px; font-size:12px; color:#cfcfe6; }
    .brand { display:flex; align-items:center; gap:10px; text-decoration:none; color:#fff; }
    .brand b { letter-spacing:1px; }
    .brand .dot { width:12px; height:12px; border-radius:50%; background:#ffd54a; display:inline-block; }
    .btn-warning { font-weight:800; }
    .muted { color:#9aa0aa; }
    .img-thumb { height:56px; width:76px; object-fit:cover; border-radius:10px; border:1px solid #2a2a33; }
  </style>
</head>
<body>
