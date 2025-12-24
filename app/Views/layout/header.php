
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Ticketing System') ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        nav a {
            margin-right: 15px;
            text-decoration: none;
        }

        .error {
            color: red;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        table th {
            background: #f4f4f4;
        }

        /* Pagination Container */
        .pagination {
            display: flex;
            list-style: none;
            padding-left: 0;
            margin-top: 15px;
        }

        /* Pagination Item */
        .pagination li {
            margin-right: 5px;
        }

        /* Pagination Link */
        .pagination li a,
        .pagination li span {
            display: block;
            padding: 6px 12px;
            text-decoration: none;
            color: #007bff;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        /* Active Page */
        .pagination li.active span {
            background-color: #007bff;
            color: #fff;
            border-color: #007bff;
        }

        /* Hover Effect */
        .pagination li a:hover {
            background-color: #e9ecef;
        }

        /* Flash Message */
        .alert {
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

    </style>
</head>
<body>

<nav>
    <h3>
        <a href="<?= site_url('/employees') ?>"
           style="text-decoration: none; color: black">
            Employees<!-- &nbsp; /-->
        </a>
        <span>/&nbsp;&nbsp;</span>
        <a href="<?= site_url('/assets') ?>"
           style="text-decoration: none; color: black">
            Assets
        </a>
        <span>/&nbsp;&nbsp;</span>
        <a href="<?= site_url('/workOrders') ?>"
           style="text-decoration: none; color: black">
            Work Orders
        </a>
    </h3>

</nav>

<hr>

<!-- Flash Message Global -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
<div class="alert alert-error">
    <?= session()->getFlashdata('error') ?>
</div>
<?php endif; ?>