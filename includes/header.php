<?php
// Файл: includes/header.php
// Назначение: Общий шаблон шапки сайта

// Определяем текущую страницу для подсветки активного пункта меню
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Корочки.есть'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome для иконок -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- НАШ СОБСТВЕННЫЙ СТИЛЬ - ВАЖНО! -->
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        /* Дополнительные стили для корректного отображения */
        .main-content {
            min-height: calc(100vh - 200px);
            padding: 40px 0;
            background-color: #f8f9fa;
        }
        
        .header {
            margin-bottom: 0;
        }
        
        .footer {
            margin-top: auto;
        }
        
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content d-flex justify-content-between align-items-center py-3">
                <a href="index.php" class="logo text-white text-decoration-none">
                    <i class="fas fa-graduation-cap"></i> Корочки.<span class="text-warning">есть</span>
                </a>
                <nav class="nav-menu">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="index.php" class="text-white text-decoration-none px-3 py-2 <?php echo $current_page == 'index.php' ? 'active bg-warning text-dark rounded' : ''; ?>">
                            <i class="fas fa-home"></i> Главная
                        </a>
                        <a href="my_applications.php" class="text-white text-decoration-none px-3 py-2 <?php echo $current_page == 'my_applications.php' ? 'active bg-warning text-dark rounded' : ''; ?>">
                            <i class="fas fa-list"></i> Мои заявки
                        </a>
                        <a href="new_application.php" class="text-white text-decoration-none px-3 py-2 <?php echo $current_page == 'new_application.php' ? 'active bg-warning text-dark rounded' : ''; ?>">
                            <i class="fas fa-plus-circle"></i> Новая заявка
                        </a>
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                            <a href="admin/dashboard.php" class="text-white text-decoration-none px-3 py-2 <?php echo $current_page == 'dashboard.php' ? 'active bg-warning text-dark rounded' : ''; ?>">
                                <i class="fas fa-cog"></i> Админ панель
                            </a>
                        <?php endif; ?>
                        <a href="logout.php" class="text-white text-decoration-none px-3 py-2">
                            <i class="fas fa-sign-out-alt"></i> Выход
                        </a>
                    <?php else: ?>
                        <a href="index.php" class="text-white text-decoration-none px-3 py-2 <?php echo $current_page == 'index.php' ? 'active bg-warning text-dark rounded' : ''; ?>">
                            <i class="fas fa-home"></i> Главная
                        </a>
                        <a href="login.php" class="text-white text-decoration-none px-3 py-2 <?php echo $current_page == 'login.php' ? 'active bg-warning text-dark rounded' : ''; ?>">
                            <i class="fas fa-sign-in-alt"></i> Вход
                        </a>
                        <a href="register.php" class="text-white text-decoration-none px-3 py-2 <?php echo $current_page == 'register.php' ? 'active bg-warning text-dark rounded' : ''; ?>">
                            <i class="fas fa-user-plus"></i> Регистрация
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>
    
    <main class="main-content">
        <div class="container">