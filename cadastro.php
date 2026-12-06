<?php
session_start();

$erro = $_SESSION["erro_cadastro"] ?? "";
$sucesso = $_SESSION["sucesso_cadastro"] ?? "";

unset($_SESSION["erro_cadastro"]);
unset($_SESSION["sucesso_cadastro"]);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Criar Conta | UNIKIVI DIGITAL</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: #081b35;
    overflow-x: hidden;
}

.pagina {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 55% 45%;
}

/* UNIVERSIDADE */

.lado-imagem {
    min-height: 100vh;
    position: relative;
    overflow: hidden;
    background:
        linear-gradient(
            135deg,
            rgba(5, 21, 48, 0.48),
            rgba(5, 21, 48, 0.78)
        ),
        url("assets/css/js/imagens/universidade.jfif");
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: flex-end;
    padding: 60px;
    animation: entradaEsquerda 1s ease both;
}

.lado-imagem::before {
    content: "";
    position: absolute;
    width: 420px;
    height: 420px;
    border: 1px solid rgba(255,255,255,0.13);
    border-radius: 50%;
    top: -170px;
    right: -150px;
    box-shadow:
        0 0 0 45px rgba(255,255,255,0.025),
        0 0 0 90px rgba(255,255,255,0.02);
    animation: flutuar 8s ease-in-out infinite;
}

.conteudo-imagem {
    position: relative;
    z-index: 2;
    max-width: 520px;
    color: white;
    animation: entradaTexto 1.2s ease both;
}

.selo {
    display: inline-block;
    padding: 9px 15px;
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 30px;
    color: #f1d38a;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 25px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(8px);
}

.conteudo-imagem h1 {
    font-size: clamp(35px, 4vw, 53px);
    line-height: 1.15;
    margin-bottom: 22px;
}

.conteudo-imagem h1 span {
    color: #e1b64f;
}

.linha-dourada {
    width: 65px;
    height: 4px;
    background: #d6ad48;
    border-radius: 10px;
    margin-bottom: 22px;
}

.conteudo-imagem p {
    font-size: 15px;
    line-height: 1.9;
    color: rgba(255,255,255,0.83);
    max-width: 440px;
}

.imagem-rodape {
    margin-top: 45px;
    font-size: 11px;
    color: rgba(255,255,255,0.55);
    letter-spacing: 1px;
}

/* LADO DIREITO */

.lado-direito {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: #0b203c;
    overflow: hidden;
    animation: entradaDireita 1s ease both;
}

/* IMAGEM DO ESTUDANTE */

.painel-estudante {
    height: 30vh;
    min-height: 175px;
    max-height: 245px;
    position: relative;
    overflow: hidden;
    background: #102b50;
}

.painel-estudante img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 35%;
    display: block;
    transition: transform 1s ease;
}

.painel-estudante:hover img {
    transform: scale(1.04);
}

.painel-estudante::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(5, 21, 48, 0.62),
        rgba(5, 21, 48, 0.08)
    );
}

.texto-estudante {
    position: absolute;
    z-index: 2;
    left: 25px;
    bottom: 19px;
    color: white;
}

.texto-estudante span {
    display: block;
    color: #e5bd60;
    font-size: 9px;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.texto-estudante h2 {
    font-size: 19px;
    font-weight: 650;
}

/* ÁREA DO FORMULÁRIO */

.area-formulario {
    flex: 1;
    padding: 17px 25px 15px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    overflow-y: auto;
    background:
        radial-gradient(
            circle at bottom right,
            rgba(198,155,53,0.09),
            transparent 40%
        ),
        #0b203c;
}

.cadastro-container {
    width: 100%;
    max-width: 335px;
}

/* MARCA */

.marca {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
}

.marca-simbolo {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: linear-gradient(135deg, #c49a3a, #e2bd65);
    color: #102b50;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 15px;
    font-weight: bold;
    box-shadow: 0 5px 15px rgba(198,155,53,0.15);
}

.marca-texto h2 {
    font-size: 16px;
    color: #ffffff;
    letter-spacing: 0.5px;
}

.marca-texto h2 span {
    color: #d6ad48;
}

.marca-texto p {
    color: #9eacc0;
    font-size: 9px;
    margin-top: 2px;
}

/* TÍTULO */

.titulo {
    margin-bottom: 13px;
}

.titulo .subtitulo {
    color: #d6ad48;
    font-size: 9px;
    font-weight: bold;
    letter-spacing: 1.7px;
    text-transform: uppercase;
    margin-bottom: 5px;
}

.titulo h3 {
    color: #ffffff;
    font-size: 22px;
    margin-bottom: 4px;
}

.titulo p {
    color: #a8b5c7;
    font-size: 10px;
    line-height: 1.5;
}

/* CAMPOS */

.campo {
    margin-bottom: 9px;
}

.campo label {
    display: block;
    color: #e4e9f0;
    font-size: 10px;
    font-weight: 600;
    margin-bottom: 5px;
}

.campo input {
    width: 100%;
    height: 36px;
    padding: 0 12px;
    border: 1px solid #e2e6ed;
    border-radius: 7px;
    background: #f8f9fc;
    color: #26364b;
    font-size: 11px;
    outline: none;
    transition: all 0.3s ease;
}

.campo input::placeholder {
    color: #aab1bd;
}

.campo input:hover {
    border-color: #d0ad5b;
    background: #ffffff;
}

.campo input:focus {
    border-color: #d6ad48;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(214,173,72,0.14);
    transform: translateY(-1px);
}

/* BOTÃO */

.botao {
    width: 100%;
    height: 40px;
    border: none;
    border-radius: 7px;
    background: linear-gradient(110deg, #c49a3a, #e0b956);
    color: #102b50;
    font-size: 11px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 4px;
    box-shadow: 0 7px 17px rgba(198,155,53,0.16);
    transition: all 0.35s ease;
}

.botao:hover {
    background: linear-gradient(110deg, #e0b956, #f0d28a);
    transform: translateY(-3px);
    box-shadow: 0 11px 22px rgba(198,155,53,0.25);
}

.botao:active {
    transform: scale(0.98);
}

/* LOGIN E RODAPÉ */

.login-link {
    text-align: center;
    margin-top: 12px;
    color: #a8b5c7;
    font-size: 10px;
}

.login-link a {
    color: #e0b956;
    text-decoration: none;
    font-weight: bold;
    margin-left: 3px;
}

.login-link a:hover {
    color: #ffffff;
    text-decoration: underline;
}

.rodape {
    text-align: center;
    margin-top: 13px;
    color: #77889f;
    font-size: 9px;
}

/* MENSAGENS DE CADASTRO */

.mensagem {
    padding: 10px;
    margin-bottom: 12px;
    border-radius: 6px;
    font-size: 12px;
    text-align: center;
}

.mensagem.erro {
    background: #442126;
    color: #ffb8b8;
    border: 1px solid #a94442;
}

.mensagem.sucesso {
    background: #183d32;
    color: #a8f0ce;
    border: 1px solid #328765;
}

/* ANIMAÇÕES */

@keyframes entradaEsquerda {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes entradaDireita {
    from {
        opacity: 0;
        transform: translateX(25px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes entradaTexto {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes flutuar {
    0%, 100% {
        transform: translateY(0) rotate(0deg);
    }
    50% {
        transform: translateY(25px) rotate(8deg);
    }
}

/* RESPONSIVIDADE */

@media (max-width: 900px) {
    .pagina {
        grid-template-columns: 50% 50%;
    }

    .lado-imagem {
        padding: 30px;
    }

    .area-formulario {
        padding-left: 18px;
        padding-right: 18px;
    }
}

@media (max-width: 700px) {
    .pagina {
        display: flex;
        flex-direction: column;
    }

    .lado-imagem {
        width: 100%;
        min-height: 230px;
        padding: 28px;
    }

    .conteudo-imagem h1 {
        font-size: 30px;
    }

    .conteudo-imagem p {
        font-size: 12px;
    }

    .imagem-rodape {
        display: none;
    }

    .lado-direito {
        width: 100%;
        min-height: auto;
    }

    .painel-estudante {
        height: 180px;
        min-height: 180px;
    }

    .area-formulario {
        padding: 25px 22px 30px;
    }

    .cadastro-container {
        max-width: 420px;
    }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
    }
}
</style>
</head>

<body>

<div class="pagina">

    <!-- FOTOGRAFIA DA UNIVERSIDADE -->
    <section class="lado-imagem">

        <div class="conteudo-imagem">

            <div class="selo">
                Universidade Kimpa Vita
            </div>

            <h1>
                O futuro académico<br>
                começa <span>aqui.</span>
            </h1>

            <div class="linha-dourada"></div>

            <p>
                Uma nova forma de estar conectado à sua universidade.
                Consulte informações académicas, encontre orientação
                e tenha os serviços universitários mais próximos de si.
            </p>

            <div class="imagem-rodape">
                UNIKIVI DIGITAL · CONHECIMENTO E INOVAÇÃO
            </div>

        </div>

    </section>

    <!-- LADO DIREITO -->
    <section class="lado-direito">

        <!-- FOTOGRAFIA DO ESTUDANTE -->
        <div class="painel-estudante">

            <img
                src="assets/css/js/imagens/estudante.jfif"
                alt="Estudante universitário">

            <div class="texto-estudante">
                <span>O seu futuro começa aqui</span>
                <h2>Bem-vindo à UNIKIVI DIGITAL</h2>
            </div>

        </div>

        <!-- FORMULÁRIO -->
        <div class="area-formulario">

            <div class="cadastro-container">

                <div class="marca">

                    <div class="marca-simbolo">U</div>

                    <div class="marca-texto">
                        <h2>UNIKIVI <span>DIGITAL</span></h2>
                        <p>Plataforma de orientação académica</p>
                    </div>

                </div>

                <div class="titulo">
                    <div class="subtitulo">
                        A sua jornada começa agora
                    </div>

                    <h3>Criar uma conta</h3>

                    <p>
                        Preencha os seus dados para aceder à plataforma.
                    </p>
                </div>
<?php if (!empty($erro)): ?>
    <div class="mensagem erro">
        <?= htmlspecialchars($erro) ?>
    </div>
<?php endif; ?>

<?php if (!empty($sucesso)): ?>
    <div class="mensagem sucesso">
        <?= htmlspecialchars($sucesso) ?>
    </div>
<?php endif; ?>
                <form action="registar.php" method="POST">

                    <div class="campo">
                        <label for="nome">Nome completo</label>
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            placeholder="Introduza o seu nome completo"
                            autocomplete="name"
                            required>
                    </div>

                    <div class="campo">
                        <label for="matricula">Número de matrícula</label>
                        <input
                            type="text"
                            id="matricula"
                            name="matricula"
                            placeholder="Introduza a sua matrícula"
                            required>
                    </div>

                    <div class="campo">
                        <label for="email">E-mail</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="exemplo@email.com"
                            autocomplete="email"
                            required>
                    </div>

                    <div class="campo">
                        <label for="senha">Palavra-passe</label>
                        <input
                            type="password"
                            id="senha"
                            name="senha"
                            placeholder="Crie uma palavra-passe"
                            minlength="8"
                            autocomplete="new-password"
                            required>
                    </div>

                    <div class="campo">
                        <label for="confirmar_senha">
                            Confirmar palavra-passe
                        </label>
                        <input
                            type="password"
                            id="confirmar_senha"
                            name="confirmar_senha"
                            placeholder="Repita a palavra-passe"
                            minlength="8"
                            autocomplete="new-password"
                            required>
                    </div>

                    <button type="submit" class="botao">
                        Criar minha conta
                    </button>

                </form>

                <div class="login-link">
                    Já possui uma conta?
                    <a href="login.php">Entrar aqui</a>
                </div>

                <div class="rodape">
                    © 2026 UNIKIVI DIGITAL. Todos os direitos reservados.
                </div>

            </div>

        </div>

    </section>

</div>

</body>
</html>
