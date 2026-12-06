
<?php
session_start();

$erro = $_SESSION["erro_funcionario"] ?? "";
unset($_SESSION["erro_funcionario"]);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso dos Funcionários | UNIKIVI DIGITAL</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #101b35;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 38px;
            border-radius: 12px;
            box-shadow: 0 10px 35px rgba(0,0,0,.25);
        }

        h2 {
            color: #142442;
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitulo {
            color: #777;
            text-align: center;
            font-size: 14px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #263650;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 19px;
            border: 1px solid #ddd;
            border-radius: 6px;
            outline: none;
        }

        input:focus {
            border-color: #c49b42;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #c49b42;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #a9812e;
        }

        .erro {
            background: #ffe6e6;
            color: #a00000;
            padding: 11px;
            border-radius: 5px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .voltar {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #142442;
            text-decoration: none;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Acesso dos Funcionários</h2>

    <p class="subtitulo">
        UNIKIVI DIGITAL — Serviços Académicos
    </p>

    <?php if (!empty($erro)): ?>
        <div class="erro">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>

    <form action="autenticar_funcionario.php" method="POST">

        <label>E-mail institucional</label>
        <input
            type="email"
            name="email"
            placeholder="Introduza o seu e-mail"
            required
        >

        <label>Palavra-passe</label>
        <input
            type="password"
            name="senha"
            placeholder="Introduza a sua palavra-passe"
            required
        >

        <button type="submit">Entrar no sistema</button>

    </form>

    <a href="index.php" class="voltar">
        Voltar à página inicial
    </a>

</div>

</body>
</html>
