
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | UNIKIVI DIGITAL</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: Arial, sans-serif;

            background:
                linear-gradient(
                    rgba(0, 0, 0, 0.15),
                    rgba(0, 0, 0, 0.20)
                ),
                url("assets/css/js/imagens/universidade.jfif");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .login-container {
            position: absolute;
            top: 35px;
            right: 45px;

            width: 100%;
            max-width: 410px;

            background: rgba(255, 255, 255, 0.96);
            padding: 38px 32px;
            border-radius: 15px;

            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            color: #10294d;
            font-size: 27px;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .destaque {
            color: #c99a36;
        }

        .logo p {
            color: #777;
            font-size: 13px;
            line-height: 1.6;
        }

        .linha {
            width: 55px;
            height: 4px;
            background: #c99a36;
            margin: 15px auto 0;
            border-radius: 5px;
        }

        .campo {
            margin-bottom: 22px;
        }

        .campo label {
            display: block;
            margin-bottom: 9px;
            color: #24364d;
            font-size: 14px;
            font-weight: bold;
        }

        .campo input {
            width: 100%;
            padding: 14px;
            border: 1px solid #d9dfe8;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        .campo input:focus {
            border-color: #c99a36;
            box-shadow: 0 0 5px rgba(201, 154, 54, 0.25);
        }

        .botao {
            width: 100%;
            padding: 15px;
            background: #10294d;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .botao:hover {
            background: #c99a36;
            transform: translateY(-2px);
        }

        .voltar {
            text-align: center;
            margin-top: 23px;
        }

        .voltar a {
            color: #10294d;
            font-size: 13px;
            text-decoration: none;
        }

        .voltar a:hover {
            color: #c99a36;
        }

        .aviso {
            text-align: center;
            color: #999;
            font-size: 11px;
            margin-top: 24px;
            line-height: 1.5;
        }

        @media (max-width: 600px) {
            body {
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }

            .login-container {
                position: relative;
                top: auto;
                right: auto;
                max-width: 410px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="logo">
            <h1>
                UNIKIVI <span class="destaque">DIGITAL</span>
            </h1>

            <p>
                Bem-vindo à plataforma académica do
                Instituto Politécnico da Universidade Kimpa Vita
            </p>

            <div class="linha"></div>
        </div>

        <form action="autenticar.php" method="POST">

            <div class="campo">
                <label for="matricula">Número de matrícula</label>
                <input
                    type="text"
                    id="matricula"
                    name="matricula"
                    placeholder="Introduza a sua matrícula"
                    required
                >
            </div>

            <div class="campo">
                <label for="senha">Palavra-passe</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Introduza a sua palavra-passe"
                    required
                >
            </div>

            <button type="submit" class="botao">
                Iniciar sessão
            </button>

        </form>

        <div class="voltar">
            <a href="index.php">← Voltar à página inicial</a>
        </div>

        <p class="aviso">
            UNIKIVI DIGITAL © 2026<br>
            Plataforma demonstrativa de serviços académicos.
        </p>

    </div>

</body>
</html>
