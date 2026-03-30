<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в систему</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

    <div class="login-container">
        <div class="login-form-wrapper">
            <h2 class="text-center mb-4">Авторизация</h2>
            
            <form action="#" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="login" class="form-label">Логин</label>
                    <input type="text" 
                           class="form-control" 
                           id="login" 
                           name="login" 
                           placeholder="Введите логин" 
                           required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           placeholder="Введите пароль" 
                           required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-login">
                        Войти
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>