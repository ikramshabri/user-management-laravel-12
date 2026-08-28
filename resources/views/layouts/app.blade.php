<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Management</title>
    <style>
        body { font: 16px system-ui; max-width: 960px; margin: 40px auto; padding: 0 18px; color: #172033; }
        nav { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; padding-bottom: 16px; }
        a { color: #155eef; text-decoration: none; }
        button, .button { background: #155eef; color: #fff; border: 0; border-radius: 6px; padding: 9px 14px; cursor: pointer; }
        .danger { background: #b42318; } .secondary { background: #475467; }
        input { display: block; width: 100%; box-sizing: border-box; padding: 9px; margin: 5px 0 4px; border: 1px solid #98a2b3; border-radius: 5px; }
        label { font-weight: 600; } form { max-width: 540px; } .field { margin: 15px 0; }
        .alert { padding: 12px; border-radius: 6px; margin: 16px 0; } .success { background: #dcfae6; } .error { background: #fee4e2; }
        .actions { display: flex; gap: 8px; } .inline { display: inline; } .right { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; } th, td { text-align: left; padding: 12px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ url('/') }}"><strong>User Management</strong></a>
        @auth
            <div>
                {{ auth()->user()->name }}
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="secondary">Logout</button>
                </form>
            </div>
        @endauth
    </nav>

    @if (session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @yield('content')
</body>
</html>
