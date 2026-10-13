<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organiser Dashboard - SWC Project</title>
    <!-- Masukkan CSS atau Tailwind/Bootstrap jika projek anda guna -->
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; margin: 0; padding: 0; color: #334155; }
        .organiser-navbar { background-color: #1e293b; color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .organiser-navbar a { color: #cbd5e1; text-decoration: none; margin-left: 20px; font-size: 14px; }
        .organiser-navbar a:hover { color: #fff; }
        .container { max-width: 1000px; margin: 30px auto; padding: 20px; }
        .card { background: #ffffff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .btn-back { display: inline-block; padding: 8px 16px; background: #e2e8f0; color: #334155; text-decoration: none; border-radius: 6px; font-size: 14px; margin-bottom: 20px; }
        .btn-back:hover { background: #cbd5e1; }
    </style>
</head>
<body>

    <!-- Header / Navbar Ringkas Organiser -->
    <div class="organiser-navbar">
        <div>
            <strong>Organiser Portal</strong>
        </div>
        <div>
            <a href="{{ route('organiser.dashboard') }}">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #cbd5e1; cursor: pointer; margin-left: 20px; font-size: 14px;">Logout</button>
            </form>
        </div>
    </div>

    <!-- Kandungan Utama (Content akan masuk sini) -->
    <div class="container">
        @yield('content')
    </div>

</body>
</html>