<?php
// Файл: index.php
session_start();

$page_title = 'Главная - Корочки.есть';

include 'includes/header.php';
?>

<div class="slider-container" id="main-slider">
    <div class="slider">
        <div class="slide">
            <img src="images/slide1.jpg" alt="Курсы программирования">
            <div class="slide-content">
                <h3>Курсы программирования</h3>
                <p>Освойте востребованные языки программирования</p>
            </div>
        </div>
        <div class="slide">
            <img src="images/slide2.jpg" alt="Веб-разработка">
            <div class="slide-content">
                <h3>Веб-разработка</h3>
                <p>Создавайте современные сайты и приложения</p>
            </div>
        </div>
        <div class="slide">
            <img src="images/slide3.jpg" alt="Английский для IT">
            <div class="slide-content">
                <h3>Английский для IT</h3>
                <p>Специализированный курс для IT-специалистов</p>
            </div>
        </div>
        <div class="slide">
            <img src="images/slide4.jpg" alt="Базы данных">
            <div class="slide-content">
                <h3>Базы данных</h3>
                <p>Изучите SQL и работу с базами данных</p>
            </div>
        </div>
    </div>
    
    <button class="slider-btn prev">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="slider-btn next">
        <i class="fas fa-chevron-right"></i>
    </button>
    
    <div class="slider-dots"></div>
</div>

<!-- Преимущества платформы -->
<div class="row mt-5">
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-laptop-code fa-3x mb-3" style="color: #667eea;"></i>
                <h5 class="card-title">Актуальные курсы</h5>
                <p class="card-text">Программы разработаны с учетом требований современного рынка труда</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-clock fa-3x mb-3" style="color: #667eea;"></i>
                <h5 class="card-title">Гибкий график</h5>
                <p class="card-text">Обучайтесь в удобное время, совмещая с работой или учебой</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-certificate fa-3x mb-3" style="color: #667eea;"></i>
                <h5 class="card-title">Сертификаты</h5>
                <p class="card-text">Получите официальный сертификат о прохождении курса</p>
            </div>
        </div>
    </div>
</div>

<!-- Информация о платформе -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">О платформе "Корочки.есть"</h3>
                <p class="card-text">
                    Корочки.есть — это современная образовательная платформа, которая помогает получить 
                    востребованные навыки в сфере IT. Мы предлагаем курсы от ведущих специалистов, 
                    гибкий график обучения и официальные сертификаты о прохождении курсов.
                </p>
                <p class="card-text">
                    Присоединяйтесь к тысячам студентов, которые уже выбрали нас для своего развития 
                    и карьерного роста. Начните свой путь в IT вместе с Корочки.есть!
                </p>
                
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <div class="text-center mt-4">
                        <a href="register.php" class="btn btn-primary me-2">
                            <i class="fas fa-user-plus"></i> Начать обучение
                        </a>
                        <a href="login.php" class="btn btn-success">
                            <i class="fas fa-sign-in-alt"></i> Войти в систему
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center mt-4">
                        <a href="new_application.php" class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Подать заявку на курс
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="js/slider.js"></script>

<?php include 'includes/footer.php'; ?>