<?php
// Файл: register.php
session_start();

$page_title = 'Регистрация - Корочки.есть';

// Получаем ошибки из сессии, если они есть
$errors = $_SESSION['registration_errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? [];

// Очищаем данные сессии после получения
unset($_SESSION['registration_errors']);
unset($_SESSION['old_data']);

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow">
            <div class="card-body p-4">
                <h1 class="text-center mb-4 h3">Регистрация</h1>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form action="register_handler.php" method="POST">
                    <div class="mb-3">
                        <label for="login" class="form-label">Логин</label>
                        <input type="text" class="form-control" id="login" name="login" required
                               placeholder="Только латиница и цифры, не менее 6 символов"
                               value="<?php echo htmlspecialchars($old_data['login'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль</label>
                        <input type="password" class="form-control" id="password" name="password" required
                               placeholder="Минимум 8 символов">
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Подтверждение пароля</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required
                               placeholder="Повторите пароль">
                    </div>
                    
                    <div class="mb-3">
                        <label for="full_name" class="form-label">ФИО</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required
                               placeholder="Иванов Иван Иванович"
                               value="<?php echo htmlspecialchars($old_data['full_name'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Телефон</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required
                               placeholder="8(999)123-45-67"
                               value="<?php echo htmlspecialchars($old_data['phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required
                               placeholder="example@mail.ru"
                               value="<?php echo htmlspecialchars($old_data['email'] ?? ''); ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-user-plus"></i> Зарегистрироваться
                    </button>
                    
                    <p class="text-center mb-0">
                        Уже есть аккаунт? <a href="login.php">Войти</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>