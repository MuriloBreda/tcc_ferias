<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>GeoSync - Cadastro Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: url('/img/imagemFundo.png') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            padding: 20px;
        }

        body::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(11, 31, 54, 0.7);
        }

        .container {
            z-index: 1;
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .card {
            background: #fff;
            width: 500px;
            padding: 30px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .card h1 {
            color: #1C3F6E;
            font-size: 22px;
            margin-bottom: 5px;
        }

        .logo {
            width: 150px;
            margin: 0 auto;
            display: block;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
            text-align: left;
        }

        label {
            font-size: 14px;
            margin-bottom: 2px;
            font-weight: 600;
            color: #1C3F6E;
        }

        input {
            width: 100%;
            padding: 11px;
            font-size: 13px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        input:focus {
            outline: none;
            border: 1px solid #2F6FB2;
        }

        button {
            padding: 12px;
            font-size: 15px;
            background: #0f3970;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
            margin-top: 10px;
        }

        button:hover {
            background: #2F6FB2;
        }

        .btn-voltar {
            font-size: 13px;
            color: #64748b;
            text-decoration: none;
            margin-top: 5px;
        }

        .btn-voltar:hover {
            color: #1C3F6E;
        }

        .errors {
            background: #ffe5e5;
            border: 1px solid #ffb3b3;
            color: #cc0000;
            padding: 10px;
            border-radius: 6px;
        }

        .errors ul {
            padding-left: 18px;
        }

        @media (max-width: 768px) {
            .card {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card">
            <h1>Cadastro de Administrador</h1>
            <a href="/"><img src="{{ asset('img/Logo.png') }}" class="logo" alt="Logo GeoSync"></a>

            <form action="/cadastro-admin" method="POST">
                @csrf

                @if($errors->any())
                    <div class="errors">
                        <ul>
                            @foreach ($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label>Nome Completo</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nome do Admin" required>
                </div>

                <div>
                    <label>E-mail Institucional</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@geosync.com"
                        required>
                </div>

                <div>
                    <label>Chave de Segurança Primária</label>
                    <input type="password" name="security_token" placeholder="Chave de ativação do Admin" required>
                </div>

                <div>
                    <label>Senha</label>
                    <input type="password" name="password" placeholder="Mínimo 6 caracteres" required>
                </div>

                <div>
                    <label>Confirmar Senha</label>
                    <input type="password" name="password_confirmation" placeholder="Repita a senha" required>
                </div>

                <button type="submit">Registrar Admin</button>
            </form>

            <a href="/login-admin" class="btn-voltar">Voltar para o Login Admin</a>
        </div>
    </div>

    <div vw class="enabled">
        <div vw-access-button class="active"></div>
        <div vw-plugin-wrapper>
            <div class="vw-plugin-top-wrapper"></div>
        </div>
    </div>
    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
    <script>new window.VLibras.Widget('https://vlibras.gov.br/app');</script>
</body>

</html>