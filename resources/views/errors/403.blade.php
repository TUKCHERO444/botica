<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>403 · Sin permiso</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            background: #f5f5f4;
            color: #292524;
        }
        .card {
            width: 100%;
            max-width: 520px;
            background: #fff;
            border: 1px solid #e7e5e4;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 10px 30px rgba(41, 37, 36, .08);
            text-align: center;
        }
        .code {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 84px;
            height: 84px;
            border-radius: 999px;
            background: #ecfdf5;
            color: #047857;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: .04em;
            margin-bottom: 20px;
        }
        h1 { margin: 0 0 10px; font-size: 22px; line-height: 1.25; }
        p { margin: 0 0 8px; color: #57534e; font-size: 15px; line-height: 1.55; }
        .user {
            margin: 18px 0 24px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #fafaf9;
            border: 1px dashed #d6d3d1;
            font-size: 14px;
            color: #44403c;
            word-break: break-word;
        }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease;
        }
        .btn-primary { background: #059669; color: #fff; }
        .btn-primary:hover { background: #047857; }
        .btn-secondary { background: #fff; color: #44403c; border-color: #d6d3d1; }
        .btn-secondary:hover { background: #fafaf9; }
        form { margin: 0; }
        .hint { margin-top: 22px; font-size: 12px; color: #a8a29e; }
    </style>
</head>
<body>
    <main class="card">
        <div class="code">403</div>

        <h1>No tienes permiso para entrar aquí</h1>
        <p>Tu usuario no tiene el permiso necesario para esta sección del panel.</p>

        @auth
            <div class="user">
                Sesión iniciada como <strong>{{ auth()->user()->name }}</strong>
                <span>({{ auth()->user()->email }})</span>
                @if (method_exists(auth()->user(), 'getRoleNames') && auth()->user()->getRoleNames()->isNotEmpty())
                    <br>Rol: {{ auth()->user()->getRoleNames()->implode(', ') }}
                @endif
            </div>

            <div class="actions">
                <a class="btn btn-primary" href="{{ \App\Support\InicioPanel::para(auth()->user()) }}">
                    Ir a mi panel
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Cerrar sesión</button>
                </form>
            </div>
        @else
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('login') }}">Iniciar sesión</a>
                <a class="btn btn-secondary" href="{{ route('home') }}">Ir a la tienda</a>
            </div>
        @endauth

        <p class="hint">Si necesitas acceso, pídele al administrador que revise los permisos de tu rol.</p>
    </main>
</body>
</html>
