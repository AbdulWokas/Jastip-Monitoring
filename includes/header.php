<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Andalang Monitoring' ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/img/jastip.png">

    <!-- Custom Styles -->
    <style>
        body {
            background: linear-gradient(to right, #e0f7fa, #f8f9fa);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .text-primary {
            color: #0d6efd !important;
            font-weight: 600;
        }

        .card {
            background: #ffffffee;
            backdrop-filter: blur(4px);
            border-radius: 1rem;
            transition: all 0.3s ease-in-out;
            border: 1px solid #e0e0e0;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .btn-primary {
            background-color: #0077b6;
            border: none;
        }

        .btn-primary:hover {
            background-color: #023e8a;
        }

        .btn-warning {
            background-color: #f9c74f;
            border: none;
            color: #000;
        }

        .btn-warning:hover {
            background-color: #f9844a;
            color: #fff;
        }

        .btn-danger {
            background-color: #f94144;
            border: none;
        }

        .btn-danger:hover {
            background-color: #d62828;
        }

        .badge {
            font-size: 0.85rem;
            padding: 0.35em 0.65em;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>
