<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Care Hub</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; }

        nav {
            position: absolute;
            top: 0; left: 0; right: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            z-index: 10;
        }
        .logo { font-size: 1.5rem; font-weight: 800; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
        .nav-links a {
            margin-left: 16px;
            text-decoration: none;
            color: #fff;
            font-weight: 600;
            text-shadow: 0 1px 4px rgba(0,0,0,0.3);
        }
        .nav-links a:hover { color: #fde68a; }

        .hero {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }
        .hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.45), rgba(0,0,0,0.65));
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 100px 20px 40px;
        }
        .hero-overlay h1 {
            font-size: 3rem;
            font-weight: 900;
            color: #fff;
            text-shadow: 0 4px 16px rgba(0,0,0,0.4);
            margin-bottom: 16px;
        }
        .hero-overlay p {
            font-size: 1.1rem;
            color: #fde68a;
            max-width: 520px;
            margin-bottom: 28px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .btn {
            background: #d97706;
            color: white;
            padding: 14px 36px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            transition: background 0.2s, transform 0.2s;
            box-shadow: 0 4px 16px rgba(0,0,0,0.3);
        }
        .btn:hover { background: #b45309; transform: scale(1.05); }
    </style>
</head>
<body>
    <nav>
        <div class="logo">🐾 Pet Care Hub</div>
        <div class="nav-links">
            @auth
                <a href="{{ url('/dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Log in</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </nav>

    <div class="hero">
        <img src="{{ asset('images/pet-hero.jpg') }}" alt="Pet Care Hub">
        <div class="hero-overlay">
            <h1>🐾 Welcome to Pet Care Hub</h1>
            <p>Your all-in-one platform for managing pet health, appointments, and care records.</p>
            <a href="{{ route('register') }}" class="btn">Get Started</a>
        </div>
    </div>
</body>
</html>