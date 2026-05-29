<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inici de Sessió</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #7ab3ec;
            font-family: 'Montserrat', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
            box-sizing: border-box;
            text-align: center;
        }

        .user-icon {
            font-size: 100px;
            color: white;
            margin-bottom: 10px;
        }

        .user-icon-bg {
            display: inline-block;
            width: 140px;
            height: 140px;
            background-color: transparent;
            border-radius: 50%;
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .user-icon-bg::after {
            content: '\f007';
            /* fa-user */
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            font-size: 120px;
            color: white;
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
        }

        h1 {
            color: white;
            font-weight: 300;
            letter-spacing: 2px;
            font-size: 28px;
            margin-bottom: 40px;
            text-transform: uppercase;
        }

        .input-group {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 5px;
            margin-bottom: 20px;
            padding: 10px 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .input-group i {
            color: #555;
            font-size: 20px;
            width: 30px;
            text-align: center;
        }

        .input-divider {
            height: 25px;
            width: 1px;
            background-color: #ccc;
            margin: 0 15px;
        }

        .input-group input {
            border: none;
            outline: none;
            flex: 1;
            font-size: 16px;
            font-family: 'Montserrat', sans-serif;
            color: #555;
            background: transparent;
        }

        .input-group input::placeholder {
            color: #999;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            color: white;
            font-size: 15px;
        }

        .options label {
            display: flex;
            align-items: center;
            cursor: pointer;
            font-weight: 400;
        }

        /* Custom checkbox */
        .custom-checkbox {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 22px;
            height: 22px;
            background-color: #616161;
            border-radius: 50%;
            margin-right: 10px;
            position: relative;
        }

        .options input[type="checkbox"] {
            display: none;
        }

        .options input[type="checkbox"]:checked+.custom-checkbox::after {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            color: white;
            font-size: 12px;
        }

        .options a {
            color: #4a4a4a;
            text-decoration: none;
            font-style: italic;
            transition: color 0.3s;
        }

        .options a:hover {
            color: white;
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 5px;
            background-color: white;
            color: #555;
            font-size: 18px;
            font-weight: 500;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .error-msg {
            color: #fff;
            background-color: #e74c3c;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <div class="login-container">
        <!-- Icona superior -->
        <div class="user-icon-bg"></div>

        <h1>INICI DE SESSIÓ</h1>

        @if($errors->any())
            <div class="error-msg">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Username / Correu -->
            <div class="input-group">
                <i class="fas fa-user"></i>
                <div class="input-divider"></div>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Correu electrònic" required
                    autofocus>
            </div>

            <!-- Contrasenya -->
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <div class="input-divider"></div>
                <input type="password" name="password" placeholder="Contrasenya" required>
            </div>

            <!-- Recorda'm & Recuperar contrasenya -->
            <div class="options">
                <label>
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span class="custom-checkbox"></span>
                    Recorda'm
                </label>
                <!-- Com que no tenim ruta de reset, podem deixar-ho buit o posar un '#' -->
                <a href="#">Has oblidat la contrasenya?</a>
            </div>

            <!-- Botó d'Enviar -->
            <button type="submit" class="btn-login">ENTRAR</button>
        </form>
    </div>

</body>

</html>