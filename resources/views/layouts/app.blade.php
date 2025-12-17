<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Tour Agency Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.3rem;
        }
        .nav-link {
            color: #ddd !important;
            font-weight: 500;
            margin-right: 8px;
        }
        .nav-link:hover {
            color: #fff !important;
            text-decoration: underline;
        }
        .user-box {
            background: rgba(255,255,255,0.1);
            color: #fff;
            padding: 6px 14px;
            border-radius: 12px;
            font-size: 0.9rem;
        }
        footer {
            margin-top: 40px;
            text-align: center;
            padding: 15px;
            color: #777;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">🌍 Туристік фирма</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('countries.index') }}">Елдер</a>
                <a class="nav-link" href="{{ route('cities.index') }}">Қалалар</a>
                <a class="nav-link" href="{{ route('hotels.index') }}">Қонақ үйлер</a>
                <a class="nav-link" href="{{ route('tours.index') }}">Турлар</a>
                <a class="nav-link" href="{{ route('clients.index') }}">Клиенттер</a>
                <a class="nav-link" href="{{ route('employees.index') }}">Қызметкерлер</a>
                <a class="nav-link" href="{{ route('reports.index') }}">Есептер</a>
            </div>

            {{-- Жүрсінбаева Мерей профилі --}}
            <div class="user-box d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name=Сұлтан+Бейбарыс&background=0D8ABC&color=fff"
                     alt="Мерей"
                     class="rounded-circle me-2"
                     width="32" height="32">
                <span><strong>Сұлтан Бейбарыс</strong><br><small>Бас директор</small></span>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

<footer>
    © {{ date('Y') }} Туристік фирма — Сұлтан Бейбарыс басшылығымен
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
