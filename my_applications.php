<?php
// Файл: my_applications.php
session_start();

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$page_title = 'Мои заявки - Корочки.есть';

// Подключаем функции для работы с заявками
require_once 'php/application_functions.php';

// Получаем данные пользователя
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'] ?? 'user';

// Получаем заявки пользователя
$applications = getUserApplications($user_id);

// Получаем сообщения из сессии
$success = $_SESSION['application_success'] ?? '';
$error = $_SESSION['application_error'] ?? '';

// Очищаем данные сессии
unset($_SESSION['application_success']);
unset($_SESSION['application_error']);

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h1>Мои заявки на обучение</h1>
    </div>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (empty($applications)): ?>
    <div class="card text-center">
        <div class="card-body">
            <h3 class="card-title">У вас пока нет заявок</h3>
            <p class="card-text">Создайте первую заявку на обучение</p>
            <a href="new_application.php" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Создать заявку
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Курс</th>
                        <th>Дата начала</th>
                        <th>Способ оплаты</th>
                        <th>Статус</th>
                        <th>Дата подачи</th>
                        <th>Отзыв</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <?php
                        $status_class = '';
                        if ($app['status'] == 'Новая') {
                            $status_class = 'status-new';
                        } elseif ($app['status'] == 'Идет обучение') {
                            $status_class = 'status-progress';
                        } elseif ($app['status'] == 'Обучение завершено') {
                            $status_class = 'status-completed';
                        }
                        ?>
                        <tr>
                            <td><?php echo $app['id']; ?></td>
                            <td><?php echo htmlspecialchars($app['course_name']); ?></td>
                            <td><?php echo date('d.m.Y', strtotime($app['desired_start_date'])); ?></td>
                            <td><?php echo htmlspecialchars($app['payment_method_name']); ?></td>
                            <td>
                                <span class="status-badge <?php echo $status_class; ?>">
                                    <?php echo htmlspecialchars($app['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d.m.Y H:i', strtotime($app['created_at'])); ?></td>
                            <td>
                                <?php if (!empty($app['review'])): ?>
                                    <?php echo htmlspecialchars($app['review']); ?>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($app['status'] == 'Обучение завершено' && empty($app['review'])): ?>
                                    <button class="btn btn-success btn-sm" onclick="showReviewForm(<?php echo $app['id']; ?>)">
                                        <i class="fas fa-star"></i> Отзыв
                                    </button>
                                    <div id="review-form-<?php echo $app['id']; ?>" style="display: none; margin-top: 10px;">
                                        <form action="review_handler.php" method="POST" class="d-flex gap-2">
                                            <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                            <input type="text" name="review" class="form-control form-control-sm" 
                                                   placeholder="Ваш отзыв..." maxlength="500" required>
                                            <button type="submit" class="btn btn-success btn-sm">OK</button>
                                            <button type="button" class="btn btn-secondary btn-sm" 
                                                    onclick="hideReviewForm(<?php echo $app['id']; ?>)">Отмена</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<script>
function showReviewForm(id) {
    document.getElementById('review-form-' + id).style.display = 'block';
}

function hideReviewForm(id) {
    document.getElementById('review-form-' + id).style.display = 'none';
}
</script>

<?php include 'includes/footer.php'; ?>