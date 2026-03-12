<?php
// Файл: new_application.php
session_start();

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$page_title = 'Новая заявка - Корочки.есть';

// Подключаем функции для работы с заявками
require_once 'php/application_functions.php';

// Получаем список способов оплаты из БД
$payment_methods = getPaymentMethods();

// Получаем сообщения из сессии (если есть)
$error = $_SESSION['application_error'] ?? '';
$old_data = $_SESSION['old_application_data'] ?? [];

// Очищаем данные сессии
unset($_SESSION['application_error']);
unset($_SESSION['old_application_data']);

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <h1 class="text-center mb-4">Новая заявка на обучение</h1>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form action="application_handler.php" method="POST">
                <div class="form-group">
                    <label for="course_name">Наименование курса *</label>
                    <input type="text" class="form-control" id="course_name" name="course_name" required
                           placeholder="Введите название курса"
                           value="<?php echo htmlspecialchars($old_data['course_name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="start_date">Желаемая дата начала *</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" required
                           value="<?php echo htmlspecialchars($old_data['start_date'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Способ оплаты *</label><br>
                    <?php foreach ($payment_methods as $method): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" 
                                   name="payment_method" 
                                   id="payment_<?php echo $method['id']; ?>" 
                                   value="<?php echo $method['id']; ?>"
                                   <?php echo (isset($old_data['payment_method']) && $old_data['payment_method'] == $method['id']) ? 'checked' : ''; ?>
                                   required>
                            <label class="form-check-label" for="payment_<?php echo $method['id']; ?>">
                                <?php echo htmlspecialchars($method['name']); ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-paper-plane"></i> Отправить заявку
                </button>
            </form>
            
            <div class="text-center mt-3">
                <a href="my_applications.php">← Вернуться к списку заявок</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>