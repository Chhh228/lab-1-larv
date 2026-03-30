<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ТехноМагазин - Главная</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        .carousel-item img {
            height: 500px;
            object-fit: cover;
        }
        
        .carousel-caption {
            background: rgba(0,0,0,0.6);
            border-radius: 10px;
            padding: 20px;
        }
        
        footer {
            background: #2c3e50;
            color: white;
            padding: 40px 0;
            margin-top: 50px;
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 24px;
        }
        
        .table-container {
            margin: 40px 0;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-laptop"></i> ТехноМагазин
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Каталог</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">О нас</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-primary text-white px-3" href="/login">
                            <i class="bi bi-box-arrow-in-right"></i> Войти
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
        </div>
        
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1498049860654-af1a5c5668ba?w=1200" class="d-block w-100" alt="Ноутбуки">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Ноутбуки премиум-класса</h2>
                    <p>Мощные решения для работы и игр</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=1200" class="d-block w-100" alt="Смартфоны">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Смартфоны 2024</h2>
                    <p>Последние модели по лучшим ценам</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1593508512255-86ab42a8e620?w=1200" class="d-block w-100" alt="VR">
                <div class="carousel-caption d-none d-md-block">
                    <h2>VR-технологии</h2>
                    <p>Погрузитесь в виртуальный мир</p>
                </div>
            </div>
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div class="container table-container">
        <h2 class="text-center mb-4">Популярные товары</h2>
        
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>№</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена</th>
                    <th>Наличие</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>MacBook Pro 16</td>
                    <td>Ноутбуки</td>
                    <td>250 000 ₽</td>
                    <td><span class="badge bg-success">В наличии</span></td>
                    <td><button class="btn btn-sm btn-primary">Купить</button></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>iPhone 15 Pro</td>
                    <td>Смартфоны</td>
                    <td>120 000 ₽</td>
                    <td><span class="badge bg-success">В наличии</span></td>
                    <td><button class="btn btn-sm btn-primary">Купить</button></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>PlayStation 5</td>
                    <td>Консоли</td>
                    <td>55 000 ₽</td>
                    <td><span class="badge bg-danger">Нет</span></td>
                    <td><button class="btn btn-sm btn-secondary" disabled>Купить</button></td>
                </tr>
            </tbody>
        </table>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="bi bi-laptop"></i> ТехноМагазин</h5>
                    <p>Лучший магазин электроники</p>
                </div>
                <div class="col-md-4">
                    <h5>Контакты</h5>
                    <p>
                        <i class="bi bi-telephone"></i> +7 (999) 123-45-67<br>
                        <i class="bi bi-envelope"></i> info@technoshop.ru
                    </p>
                </div>
                <div class="col-md-4">
                    <h5>Соцсети</h5>
                    <i class="bi bi-vk fs-4"></i>
                    <i class="bi bi-telegram fs-4 ms-3"></i>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2024 ТехноМагазин</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>