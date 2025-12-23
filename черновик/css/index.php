<?php
$fullname = htmlspecialchars($_POST['fullname']);
$password = htmlspecialchars($_POST['password']);
$avatarPath = '';
if (strlen($fullname) < 6) {
    die('Ошибка: ФИО должно содержать минимум 6 символов. <a href="index.html">Назад</a>');
}
if (strlen($password) < 6) {
    die('Ошибка: Пароль должен содержать минимум 6 символов. <a href="index.html">Назад</a>');
}
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $avatarPath = $_FILES['avatar']['name'];
    move_uploaded_file($_FILES['avatar']['tmp_name'], $avatarPath);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Отображение данных</title>
</head>
<body>
    <a href="index.html">Выйти из аккаунта</a>
    <h2>Введённые данные</h2>
    <p><strong>Ваше ФИО и пароль:</strong> <?php echo $fullname; ?> | <?php echo $password; ?> </p>
    <?php if ($avatarPath): ?>
        <img src="<?php echo htmlspecialchars($avatarPath); ?>" alt="Аватар" style="max-width: 200px; max-height: 200px;">
    <?php else: ?>
        <p>Аватар не загружен.</p>
    <?php endif; ?>
</body>
</html>