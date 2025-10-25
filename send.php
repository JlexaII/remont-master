<?php
// #начало Обработчик данных
header("Content-Type: text/html; charset=UTF-8");

// ==== НАСТРОЙКИ TELEGRAM ====
$token = "8037027621:AAGMoUXOdlEtMY1FBH8sRB5W0-4cbgxz_xk"; // токен бота
$chat_id = "-4939692749"; // ID канала, группы или пользователя

// ==== ПОЛУЧЕНИЕ ДАННЫХ ИЗ ФОРМЫ ====
$name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
$phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
$subject = isset($_POST['subject']) ? htmlspecialchars(trim($_POST['subject'])) : '';
$mes = isset($_POST['mes']) ? htmlspecialchars(trim($_POST['mes'])) : '';
$ip_r = $_SERVER['REMOTE_ADDR'];

// Проверка, чтобы телефон не был пустым
if (empty($phone)) {
    echo '<h2><p align=center><font color="red">Внимание! Поле "Телефон" обязательно для заполнения.<br><br><a href="javascript:history.back()">Вернуться назад</a></p></h2>';
    exit;
}

// ==== СООБЩЕНИЕ ДЛЯ TELEGRAM ====
$txt = "📩 <b>Новая заявка с сайта!</b>\n"
     . "👤 Имя: <b>$name</b>\n"
     . "📞 Телефон: <b>$phone</b>\n"
     . "🧾 Тема: $subject\n"
     . "💬 Сообщение: $mes\n"
     . "🌐 Страница: " . $_SERVER['HTTP_REFERER'] . "\n"
     . "💻 IP: <a href='http://ipgeobase.ru/?address=$ip_r'>$ip_r</a>\n"
     . "⏰ Время: " . date("Y-m-d H:i:s");

// ==== ОТПРАВКА В TELEGRAM ====
$sendToTelegram = fopen("https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&parse_mode=HTML&text=" . urlencode($txt), "r");

// ==== СТРАНИЦА ПОДТВЕРЖДЕНИЯ ====
if ($sendToTelegram) {
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8" />
    <meta name='robots' content='noindex,follow' />
    <title>Ваш заказ принят!</title>
    <link rel="stylesheet" href="cssl/style.css" />
    <style>
        #senks_block {color: #313E47;text-align: center;position: fixed;top: 10%;width: 100%;}
        #senks_block img {width: 185px;margin-bottom: 10px;}
        #senks_block h1 {font-size: 36px;font-weight: 700;text-transform: uppercase;color: rgba(9, 14, 100, 0.7);}
        .senks_text {line-height: 1.2;font-size: 18px;margin: 25px auto;}
        .senks_red {color: #fff;font-size: 19px;font-weight: bold;background: rgba(9, 14, 100, 0.7);height: 45px;line-height: 45px;}
    </style>
</head>
<body style="background-size: 100% 100%;">
    <div id="senks_block">
        <img src="index.png" alt="">
        <h1><?= htmlspecialchars($name) ?><br>Ваш заказ принят!</h1>
        <p class='senks_text'>
            В рабочее время ожидайте звонок от нашего оператора для подтверждения заказа.<br><br>
            Пожалуйста, проконтролируйте чтобы ваш контактный телефон <b>"<?= htmlspecialchars($phone) ?>"</b> был включен.
        </p>
        <p class='senks_red'>Пожалуйста, <?= htmlspecialchars($name) ?>, дождитесь звонка от оператора</p>
    </div>
</body>
</html>
<?php
} else {
    echo "Ошибка отправки в Telegram. Пожалуйста, попробуйте позже.";
}
?>
