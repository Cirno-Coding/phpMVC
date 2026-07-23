<?php

$pageTitle = $pageTitle ?? "Мини MVC";
$successMessage = flash("success");
$errorMessage = flash("error");

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-body-tertiary">
    <nav class="navbar navbar-expland-lg bg-dark navbar-dark">
        <div class="container">
            <a href="/" class="navbar-brand">Мини MVC</a>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="mainNavbar" class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a href="/" class="nav-link">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a href="/tasks" class="nav-link">Задачи</a>
                    </li>
                    <li class="nav-item">
                        <a href="/tasks/create" class="nav-link">Добавить задачу</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <?php if ($successMessage): ?>
            <div
                class="alert alert-success alert-dismissible fade show"
                role="alert"
            >
                <?= escape($successMessage) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>
            </div>
        <?php endif; ?>
        <?php if ($errorMessage): ?>
            <div
                class="alert alert-danger"
                role="alert"
            >
                <?= escape($errorMessage) ?>
            </div>
        <?php endif; ?>

        <?php require $viewPath; ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>