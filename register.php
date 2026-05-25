<?php
session_start();
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $con->real_escape_string($_POST['fullname']);
    $phone = $con->real_escape_string($_POST['phone']);
    $email = $con->real_escape_string($_POST['email']);
    $login = $con->real_escape_string($_POST['login']);
    $password = $_POST['password'];
    
    // Проверка уникальности логина
    $check = $con->query("SELECT id FROM users WHERE login = '$login'");
    if ($check->num_rows > 0) {
        $error = 'Этот логин уже занят. Пожалуйста, выберите другой.';
    } else {
        // Валидация
        if (strlen($login) < 6 || !preg_match('/^[a-zA-Z0-9]+$/', $login)) {
            $error = 'Логин должен содержать только латинские буквы и цифры, минимум 6 символов';
        } elseif (strlen($password) < 8) {
            $error = 'Пароль должен содержать минимум 8 символов';
        } else {
            $con->query("INSERT INTO users (fullname, phone, email, login, password, role) 
                         VALUES ('$fullname', '$phone', '$email', '$login', '$password', 'user')");
            
            if ($con->affected_rows > 0) {
                $success = 'Регистрация успешна! Теперь вы можете войти.';
            } else {
                $error = 'Ошибка регистрации: ' . $con->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Регистрация — Конференции.РФ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #343A40;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            max-width: 390px;
            width: 100%;
            background: #FFFFFF;
            border-radius: 24px;
            padding: 32px 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .index-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #28A745;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 24px;
        }

        h1 {
            font-size: 36px;
            font-weight: 700;
            color: #343A40;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 16px;
            color: #6c757d;
            margin-bottom: 28px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        label {
            font-size: 14px;
            font-weight: 500;
            color: #343A40;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            font-size: 16px;
            border: 1.5px solid #CED4DA;
            border-radius: 12px;
            outline: none;
        }

        input:focus {
            border-color: #28A745;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
        }

        .hint {
            font-size: 12px;
            color: #6c757d;
        }

        .btn-register {
            background: #28A745;
            color: white;
            border: none;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 40px;
            cursor: pointer;
            margin-top: 8px;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .login-link {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #6c757d;
        }

        .login-link a {
            color: #28A745;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
<div class="register-container">
    <a href="index.php" class="index-link">◄ На главную</a>
    <h1>Регистрация</h1>
    <p class="subtitle">Создайте аккаунт для бронирования помещений</p>

    <?php if ($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="success-message"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" id="registerForm">
        <div class="input-group">
            <label>ФИО *</label>
            <input type="text" name="fullname" required>
        </div>
        <div class="input-group">
            <label>Телефон *</label>
            <input type="tel" name="phone" required placeholder="+7(999)123-45-67">
            <span class="hint">Формат: +7(999)123-45-67</span>
        </div>
        <div class="input-group">
            <label>Email *</label>
            <input type="email" name="email" required>
        </div>
        <div class="input-group">
            <label>Логин * (латиница + цифры, от 6 символов)</label>
            <input type="text" name="login" pattern="[a-zA-Z0-9]{6,}" required>
        </div>
        <div class="input-group">
            <label>Пароль * (от 8 символов)</label>
            <input type="password" name="password" minlength="8" required>
        </div>
        <button type="submit" class="btn-register">Зарегистрироваться</button>
    </form>
    <div class="login-link">
        Уже есть аккаунт? <a href="login.php">Войти</a>
    </div>
</div>

<script>
    const form = document.getElementById('registerForm');
    form.addEventListener('submit', function(e) {
        const login = document.querySelector('input[name="login"]').value;
        const password = document.querySelector('input[name="password"]').value;
        
        if (!/^[a-zA-Z0-9]{6,}$/.test(login)) {
            e.preventDefault();
            alert('Логин должен содержать только латинские буквы и цифры, минимум 6 символов');
        } else if (password.length < 8) {
            e.preventDefault();
            alert('Пароль должен содержать минимум 8 символов');
        }
    });
</script>
</body>
</html>