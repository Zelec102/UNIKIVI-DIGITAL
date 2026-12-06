<?php
session_start();

$erroCadastro = $_SESSION["erro_cadastro"] ?? "";
$sucessoCadastro = $_SESSION["sucesso_cadastro"] ?? "";
$erroLogin = $_SESSION["erro_login"] ?? "";

unset($_SESSION["erro_cadastro"]);
unset($_SESSION["sucesso_cadastro"]);
unset($_SESSION["erro_login"]);

$modo = $_GET["modo"] ?? "cadastro";

if (!in_array($modo, ["cadastro", "login"])) {
    $modo = "cadastro";
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>UNIKIVI DIGITAL | Portal Académico</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap');

:root {
    --navy: #101c32;
    --navy-light: #1a2b47;
    --gold: #d6ad60;
    --gold-light: #f0d49a;
    --white: #ffffff;
    --muted: #8490a3;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--navy);
    min-height: 100vh;
    overflow-x: hidden;
}

.container {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 43% 57%;
}

/* LADO DA UNIVERSIDADE */

.universidade {
    position: relative;
    min-height: 100vh;
    background:
        linear-gradient(180deg,
        rgba(9,20,39,.12),
        rgba(9,20,39,.88)),
        url("assets/css/js/imagens/universidade.jfif");

    background-size: cover;
    background-position: center;
    display: flex;
    align-items: flex-end;
    padding: 55px;
    overflow: hidden;
}

.universidade::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        120deg,
        rgba(214,173,96,.12),
        transparent 55%
    );
    pointer-events: none;
}

.marca {
    position: absolute;
    top: 35px;
    left: 40px;
    color: white;
    display: flex;
    align-items: center;
    gap: 12px;
    z-index: 2;
}

.logo-simbolo {
    width: 43px;
    height: 43px;
    border: 1px solid var(--gold);
    color: var(--gold-light);
    display: grid;
    place-items: center;
    border-radius: 12px;
    font-weight: 800;
    font-size: 20px;
}

.marca span {
    font-size: 15px;
    font-weight: 800;
    letter-spacing: 2px;
}

.texto-universidade {
    position: relative;
    z-index: 2;
    max-width: 500px;
    color: white;
    animation: surgir 1s ease;
}

.etiqueta {
    display: inline-block;
    color: var(--gold-light);
    border: 1px solid rgba(240,212,154,.45);
    background: rgba(214,173,96,.12);
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 11px;
    letter-spacing: 1.5px;
    margin-bottom: 23px;
}

.texto-universidade h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(36px, 4vw, 55px);
    line-height: 1.12;
    margin-bottom: 20px;
}

.texto-universidade h1 span {
    color: var(--gold-light);
}

.texto-universidade p {
    font-size: 15px;
    line-height: 1.8;
    color: rgba(255,255,255,.82);
    max-width: 420px;
}

.linha-dourada {
    width: 65px;
    height: 3px;
    background: var(--gold);
    margin: 25px 0;
}

/* LADO DIREITO */

.lado-direito {
    background:
        radial-gradient(circle at 90% 10%,
        rgba(214,173,96,.12), transparent 30%),
        var(--navy);

    min-height: 100vh;
    padding: 28px 35px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
}

.cabecalho-direito {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 23px;
}

.cabecalho-direito h2 {
    color: white;
    font-size: 18px;
    letter-spacing: 1px;
}

.cabecalho-direito h2 span {
    color: var(--gold);
}

.estado-online {
    color: #9ce0ba;
    font-size: 11px;
    display: flex;
    align-items: center;
    gap: 7px;
}

.estado-online i {
    width: 7px;
    height: 7px;
    background: #53d18b;
    border-radius: 50%;
    box-shadow: 0 0 12px #53d18b;
}

/* COMPOSIÇÃO FOTO + FORMULÁRIO */

.conteudo-direito {
    display: grid;
    grid-template-columns: minmax(180px, .78fr) minmax(280px, 1.22fr);
    gap: 18px;
    align-items: stretch;
    max-width: 850px;
    width: 100%;
    margin: 0 auto;
}

/* FOTO DO ESTUDANTE */

.foto-painel {
    position: relative;
    min-height: 610px;
    border-radius: 19px;
    overflow: hidden;
    background: #243550;
    box-shadow: 0 20px 50px rgba(0,0,0,.25);
    animation: subir .9s ease;
}

.foto-painel img {
    width: 100%;
    height: 100%;
    position: absolute;
    inset: 0;
    object-fit: cover;
    object-position: center;
    transition: transform .8s ease;
}

.foto-painel:hover img {
    transform: scale(1.045);
}

.foto-painel::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        180deg,
        rgba(9,20,39,.03) 25%,
        rgba(9,20,39,.95) 100%
    );
}

.conteudo-foto {
    position: absolute;
    z-index: 2;
    bottom: 25px;
    left: 19px;
    right: 19px;
    color: white;
}

.conteudo-foto h3 {
    font-family: 'Playfair Display', serif;
    font-size: 23px;
    margin-bottom: 8px;
}

.conteudo-foto p {
    font-size: 12px;
    color: #d8deea;
    line-height: 1.6;
}

.grafico {
    display: flex;
    align-items: flex-end;
    gap: 7px;
    height: 55px;
    margin-top: 18px;
    padding: 10px 12px;
    border-radius: 9px;
    background: rgba(255,255,255,.10);
    backdrop-filter: blur(8px);
}

.grafico span {
    flex: 1;
    background: linear-gradient(
        180deg,
        var(--gold-light),
        var(--gold)
    );
    border-radius: 4px 4px 1px 1px;
    animation: crescer 1.2s ease backwards;
}

.grafico span:nth-child(1) {height: 35%;}
.grafico span:nth-child(2) {height: 60%; animation-delay: .1s;}
.grafico span:nth-child(3) {height: 45%; animation-delay: .2s;}
.grafico span:nth-child(4) {height: 85%; animation-delay: .3s;}
.grafico span:nth-child(5) {height: 65%; animation-delay: .4s;}
.grafico span:nth-child(6) {height: 100%; animation-delay: .5s;}

/* CARTÃO DO FORMULÁRIO */

.formulario-area {
    background: rgba(255,255,255,.045);
    border: 1px solid rgba(255,255,255,.09);
    border-radius: 19px;
    padding: 27px 25px;
    backdrop-filter: blur(15px);
    animation: surgir .8s ease;
}

.titulo-formulario {
    margin-bottom: 18px;
}

.titulo-formulario .subtitulo {
    color: var(--gold);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.6px;
    margin-bottom: 9px;
}

.titulo-formulario h3 {
    color: white;
    font-size: 25px;
    margin-bottom: 7px;
}

.titulo-formulario p {
    color: #9ba8bb;
    font-size: 12px;
    line-height: 1.6;
}

/* BOTÕES DE ALTERNÂNCIA */

.opcoes {
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: rgba(0,0,0,.20);
    padding: 5px;
    border-radius: 9px;
    margin-bottom: 22px;
}

.opcoes button {
    border: none;
    padding: 11px 5px;
    border-radius: 7px;
    background: transparent;
    color: #9ba8bb;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .3s;
}

.opcoes button.ativo {
    color: var(--navy);
    background: var(--gold);
    box-shadow: 0 4px 12px rgba(214,173,96,.18);
}

/* FORMULÁRIOS */

.formulario {
    display: none;
    animation: surgir .4s ease;
}

.formulario.ativo {
    display: block;
}

.campo {
    margin-bottom: 13px;
}

.campo label {
    display: block;
    color: #dbe1eb;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 7px;
}

.campo input {
    width: 100%;
    height: 43px;
    padding: 0 13px;
    background: #f8f9fc;
    color: #17243a;
    border: 1px solid transparent;
    border-radius: 7px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
    transition: .25s;
}

.campo input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(214,173,96,.15);
    transform: translateY(-1px);
}

.campo input::placeholder {
    color: #9ca5b3;
}

.botao {
    width: 100%;
    height: 46px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(
        110deg,
        #c69b4e,
        #efd49b
    );
    color: #142039;
    font-family: inherit;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    margin-top: 7px;
    transition: .3s;
    box-shadow: 0 8px 22px rgba(214,173,96,.15);
}

.botao:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(214,173,96,.25);
    filter: brightness(1.07);
}

.botao:active {
    transform: scale(.98);
}

.mensagem {
    padding: 11px;
    border-radius: 7px;
    margin-bottom: 14px;
    font-size: 12px;
    line-height: 1.5;
}

.erro {
    background: rgba(220,65,75,.15);
    color: #ffb7bb;
    border: 1px solid rgba(220,65,75,.3);
}

.sucesso {
    background: rgba(63,190,125,.13);
    color: #a7edc3;
    border: 1px solid rgba(63,190,125,.3);
}

.rodape {
    text-align: center;
    color: #78869a;
    font-size: 10px;
    margin-top: 21px;
}

/* ANIMAÇÕES */

@keyframes surgir {
    from {
        opacity: 0;
        transform: translateY(16px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes subir {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes crescer {
    from {height: 0;}
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }
}

/* TABLETS */

@media(max-width: 1050px) {
    .container {
        grid-template-columns: 36% 64%;
    }

    .universidade {
        padding: 30px;
    }

    .lado-direito {
        padding: 25px 20px;
    }

    .conteudo-direito {
        grid-template-columns: minmax(140px, .7fr) minmax(270px, 1.3fr);
        gap: 12px;
    }

    .foto-painel {
        min-height: 590px;
    }

    .formulario-area {
        padding: 23px 19px;
    }
}

/* ECRÃS PEQUENOS */

@media(max-width: 760px) {
    .container {
        grid-template-columns: 1fr;
    }

    .universidade {
        min-height: 250px;
        padding: 30px;
    }

    .marca {
        top: 20px;
        left: 25px;
    }

    .texto-universidade h1 {
        font-size: 34px;
    }

    .texto-universidade p {
        font-size: 13px;
    }

    .lado-direito {
        min-height: auto;
        padding: 25px 18px;
    }

    .conteudo-direito {
        grid-template-columns: 1fr;
        max-width: 480px;
    }

    .foto-painel {
        min-height: 240px;
    }

    .foto-painel img {
        object-position: center 35%;
    }

    .conteudo-foto {
        bottom: 15px;
    }

    .conteudo-foto h3 {
        font-size: 20px;
    }

    .grafico {
        max-width: 200px;
        height: 38px;
    }

    .formulario-area {
        padding: 25px 20px;
    }
}
</style>
</head>

<body>

<div class="container">

    <!-- UNIVERSIDADE -->

    <section class="universidade">

        <div class="marca">
            <div class="logo-simbolo">U</div>
            <span>UNIKIVI DIGITAL</span>
        </div>

        <div class="texto-universidade">

            <span class="etiqueta">
                PORTAL ACADÉMICO DIGITAL
            </span>

            <h1>
                O teu futuro começa com
                <span>novas possibilidades.</span>
            </h1>

            <div class="linha-dourada"></div>

            <p>
                Acede aos teus serviços académicos,
                acompanha o teu percurso universitário
                e descobre uma nova forma de estar
                ligado à Universidade Kimpa Vita.
            </p>

        </div>

    </section>

    <!-- ÁREA DIREITA -->

    <section class="lado-direito">

        <div class="cabecalho-direito">

            <h2>UNIKIVI <span>DIGITAL</span></h2>

            <div class="estado-online">
                <i></i>
                Portal académico
            </div>

        </div>

        <div class="conteudo-direito">

            <!-- FOTOGRAFIA DO ESTUDANTE -->

            <div class="foto-painel">

                <img
                    src="assets/css/js/imagens/estudante.jfif"
                    alt="Estudante universitário"
                >

                <div class="conteudo-foto">

                    <h3>O conhecimento abre caminhos.</h3>

                    <p>
                        Acompanha a tua jornada académica
                        num único espaço digital.
                    </p>

                    <div class="grafico">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                </div>

            </div>

            <!-- FORMULÁRIO -->

            <div class="formulario-area">

                <div class="titulo-formulario">

                    <div class="subtitulo">
                        Área dos estudantes
                    </div>

                    <h3>Bem-vindo!</h3>

                    <p>
                        Acede à tua conta ou cria o teu
                        registo no UNIKIVI DIGITAL.
                    </p>

                </div>

                <!-- ALTERNAR FORMULÁRIOS -->

                <div class="opcoes">

                    <button
                        type="button"
                        id="btnCadastro"
                        onclick="mostrarFormulario('cadastro')">
                        Criar conta
                    </button>

                    <button
                        type="button"
                        id="btnLogin"
                        onclick="mostrarFormulario('login')">
                        Iniciar sessão
                    </button>

                </div>

                <!-- CADASTRO -->

                
<!-- CADASTRO -->

<form
    action="registar.php"
    method="POST"
    class="formulario"
    id="formCadastro">

    <div class="titulo-formulario">
        <h3>Criar conta</h3>
        <p>Preenche os teus dados para aceder ao portal.</p>
    </div>

    <?php if ($erroCadastro): ?>
        <div class="mensagem erro">
            <?php echo htmlspecialchars($erroCadastro); ?>
        </div>
    <?php endif; ?>

    <div class="campo">
        <label>Nome completo</label>
        <input
            type="text"
            name="nome"
            placeholder="Introduz o teu nome completo"
            required>
    </div>

    <div class="campo">
        <label>E-mail</label>
        <input
            type="email"
            name="email"
            placeholder="exemplo@email.com"
            required>
    </div>

    <div class="campo">
        <label>Palavra-passe</label>
        <input
            type="password"
            name="senha"
            placeholder="Mínimo de 8 caracteres"
            minlength="8"
            required>
    </div>

    <div class="campo">
        <label>Confirmar palavra-passe</label>
        <input
            type="password"
            name="confirmar_senha"
            placeholder="Repete a palavra-passe"
            required>
    </div>

    <button type="submit" class="botao">
        Criar minha conta →
    </button>

</form>


                <!-- LOGIN -->

                <form
                    action="autenticar.php"
                    method="POST"
                    class="formulario"
                    id="formLogin">

                    <div class="titulo-formulario">
                        <h3>Iniciar sessão</h3>
                        <p>Entra para aceder aos teus serviços académicos.</p>
                    </div>

                    <?php if ($erroLogin): ?>
                        <div class="mensagem erro">
                            <?php echo htmlspecialchars($erroLogin); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($sucessoCadastro): ?>
                        <div class="mensagem sucesso">
                            <?php echo htmlspecialchars($sucessoCadastro); ?>
                        </div>
                    <?php endif; ?>

                    <div class="campo">
                        <label>Número de matrícula</label>
                        <input
                            type="text"
                            name="matricula"
                            placeholder="Introduz a tua matrícula"
                            required>
                    </div>

                    <div class="campo">
                        <label>Palavra-passe</label>
                        <input
                            type="password"
                            name="senha"
                            placeholder="Introduz a tua palavra-passe"
                            required>
                    </div>

                    <button type="submit" class="botao">
                        Entrar no portal →
                    </button>

                </form>

            </div>

        </div>

        <div class="rodape">
            UNIVERSIDADE KIMPA VITA · UNIKIVI DIGITAL
        </div>

    </section>

</div>

<script>

function mostrarFormulario(modo) {

    const cadastro = document.getElementById("formCadastro");
    const login = document.getElementById("formLogin");

    const btnCadastro = document.getElementById("btnCadastro");
    const btnLogin = document.getElementById("btnLogin");

    if (modo === "login") {

        cadastro.classList.remove("ativo");
        login.classList.add("ativo");

        btnCadastro.classList.remove("ativo");
        btnLogin.classList.add("ativo");

    } else {

        login.classList.remove("ativo");
        cadastro.classList.add("ativo");

        btnLogin.classList.remove("ativo");
        btnCadastro.classList.add("ativo");

    }
}

const modoInicial = <?php echo json_encode($modo); ?>;

mostrarFormulario(modoInicial);

</script>


    </script>

    <!-- INTEGRAÇÃO DA AIOA - BOTPress -->
    <script src="https://cdn.botpress.cloud/webchat/v3.7/inject.js"></script>
    <script src="https://files.bpcontent.cloud/2026/12/03/13/20261203132204-1MIMQ7IM.js" defer></script>


</body>
</html>