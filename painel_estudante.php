
<?php
session_start();

// Verificar se o estudante iniciou sessão
if (!isset($_SESSION["estudante_id"])) {
    header("Location: login.php");
    exit();
}

$nome = $_SESSION["nome_estudante"];
$matricula = $_SESSION["matricula"];

// Fotografias do carrossel
$imagens = [
    "assets/css/js/imagens/universidade.jfif",
    "assets/css/js/imagens/estudante.jfif",
    "assets/css/js/imagens/imagem1.jfif",
    "assets/css/js/imagens/imagem2.jfif",
    "assets/css/js/imagens/imagem3.jfif",
    "assets/css/js/imagens/imagem4.jfif",
    "assets/css/js/imagens/imagem5.jfif",
    "assets/css/js/imagens/imagem6.jfif"
];
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Painel do Estudante | UNIKIVI DIGITAL</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: #f2f5fa;
    color: #172b45;
}

/* CABEÇALHO */

.topo {
    background: #081b35;
    color: white;
    padding: 17px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    z-index: 10;
    box-shadow: 0 3px 15px rgba(0,0,0,.12);
}

.logo {
    font-size: 23px;
    font-weight: 800;
    letter-spacing: .5px;
}

.logo span {
    color: #d6ad48;
}

.topo-direita {
    display: flex;
    align-items: center;
    gap: 25px;
}

.topo-direita a {
    color: #f1d38a;
    text-decoration: none;
    font-size: 13px;
    transition: .3s;
}

.topo-direita a:hover {
    color: white;
}

/* CONTEÚDO */

.conteudo {
    padding: 20px 4%;
    max-width: 1700px;
    margin: auto;
}

/* BOAS-VINDAS */

.boas-vindas {
    background: linear-gradient(120deg, #0b203c, #173c68);
    color: white;
    padding: 17px 25px;
    border-radius: 11px;
    margin-bottom: 17px;
    position: relative;
    overflow: hidden;
}

.boas-vindas:after {
    content: "";
    position: absolute;
    width: 150px;
    height: 150px;
    border: 1px solid rgba(255,255,255,.09);
    border-radius: 50%;
    right: 7%;
    top: -85px;
}

.boas-vindas .subtitulo {
    color: #e0b956;
    font-size: 10px;
    letter-spacing: 2px;
    margin-bottom: 6px;
    font-weight: 700;
}

.boas-vindas h1 {
    font-size: 21px;
    margin-bottom: 5px;
}

.boas-vindas p {
    color: #d0d9e5;
    font-size: 12px;
}

.informacoes {
    display: flex;
    gap: 9px;
    margin-top: 11px;
    flex-wrap: wrap;
}

.informacoes div {
    background: rgba(255,255,255,.10);
    padding: 7px 12px;
    border-radius: 6px;
    font-size: 10px;
}

/* CARROSSEL */

.carrossel {
    width: 100%;
    height: 580px;
    position: relative;
    overflow: hidden;
    border-radius: 13px;
    margin-bottom: 38px;
    background: #081b35;
    box-shadow: 0 9px 30px rgba(8,27,53,.16);
}

.slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    visibility: hidden;
    transition: opacity 1s ease, visibility 1s ease;
}

.slide.ativo {
    opacity: 1;
    visibility: visible;
    z-index: 1;
}

.slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    transform: scale(1.06);
    transition: transform 7s ease;
}

.slide.ativo img {
    transform: scale(1);
}

.slide:after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(5,19,39,.84) 0%,
        rgba(5,19,39,.52) 45%,
        rgba(5,19,39,.08) 100%
    );
}

/* FAIXA DE INFORMAÇÕES EM MOVIMENTO */

.faixa-comunicados {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 46px;
    display: flex;
    align-items: stretch;
    z-index: 5;
    background: rgba(5,19,39,.87);
    border-bottom: 1px solid rgba(255,255,255,.16);
    overflow: hidden;
}

.faixa-etiqueta {
    background: #d6ad48;
    color: #081b35;
    padding: 0 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .5px;
    position: relative;
    z-index: 2;
}

.faixa-movimento {
    flex: 1;
    overflow: hidden;
    display: flex;
    align-items: center;
}

.faixa-texto {
    display: flex;
    align-items: center;
    white-space: nowrap;
    width: max-content;
    animation: passarComunicados 34s linear infinite;
}

.faixa-texto span {
    color: white;
    font-size: 12px;
    padding: 0 35px;
    font-weight: 500;
}

.faixa-texto span::first-letter {
    color: #e7c36c;
}

.faixa-movimento:hover .faixa-texto {
    animation-play-state: paused;
}

@keyframes passarComunicados {
    from {
        transform: translateX(0);
    }
    to {
        transform: translateX(-50%);
    }
}

/* TEXTO SOBRE AS FOTOGRAFIAS */

.slide-texto {
    position: absolute;
    z-index: 2;
    left: 7%;
    bottom: 20%;
    max-width: 650px;
    color: white;
}

.slide-texto span {
    color: #e7c36c;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.slide-texto h2 {
    font-size: 43px;
    line-height: 1.2;
    margin: 15px 0;
    max-width: 620px;
}

.slide-texto p {
    font-size: 15px;
    line-height: 1.7;
    color: #e6edf5;
    max-width: 500px;
}

/* SETAS */

.seta {
    position: absolute;
    top: 53%;
    transform: translateY(-50%);
    width: 46px;
    height: 46px;
    border: 1px solid rgba(255,255,255,.5);
    border-radius: 50%;
    background: rgba(8,27,53,.48);
    color: white;
    font-size: 25px;
    cursor: pointer;
    z-index: 4;
    transition: .3s;
}

.seta:hover {
    background: #d6ad48;
    border-color: #d6ad48;
    color: #081b35;
}

.seta.anterior {
    left: 20px;
}

.seta.proxima {
    right: 20px;
}

/* INDICADORES */

.indicadores {
    position: absolute;
    z-index: 4;
    bottom: 22px;
    left: 7%;
    display: flex;
    gap: 9px;
}

.indicador {
    width: 25px;
    height: 4px;
    border: none;
    border-radius: 10px;
    background: rgba(255,255,255,.55);
    cursor: pointer;
    transition: .3s;
}

.indicador.ativo {
    width: 43px;
    background: #e7c36c;
}

/* SECÇÕES */

.titulo-secao {
    font-size: 21px;
    margin-bottom: 7px;
    color: #102b4b;
}

.subtitulo-secao {
    font-size: 12px;
    color: #8390a1;
    margin-bottom: 20px;
}

/* NOTÍCIAS */

.noticias {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 19px;
    margin-bottom: 42px;
}

.noticia {
    background: white;
    border-radius: 12px;
    padding: 23px;
    border: 1px solid #e6ebf2;
    transition: .3s;
    position: relative;
    overflow: hidden;
}

.noticia:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 28px rgba(8,27,53,.08);
}

.noticia-topo {
    width: 43px;
    height: 43px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 17px;
}

.cor-azul {
    background: #e8f0fb;
}

.cor-dourada {
    background: #fff4d9;
}

.cor-verde {
    background: #e6f6ee;
}

.noticia small {
    color: #b38b31;
    font-size: 10px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.noticia h3 {
    font-size: 16px;
    margin: 9px 0;
}

.noticia p {
    font-size: 12px;
    line-height: 1.7;
    color: #78879a;
}

/* SERVIÇOS */

.servicos {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
}

.cartao {
    background: white;
    padding: 24px;
    border-radius: 12px;
    border: 1px solid #e4e9f0;
    transition: .3s;
    display: block;
}

.cartao:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(8,27,53,.09);
}

.cartao-link {
    text-decoration: none;
    color: inherit;
}

.icone {
    font-size: 29px;
    margin-bottom: 15px;
}

.cartao h3 {
    font-size: 15px;
    margin-bottom: 9px;
}

.cartao p {
    font-size: 12px;
    color: #718096;
    line-height: 1.7;
}

.estado {
    display: inline-block;
    margin-top: 15px;
    font-size: 10px;
    color: #9a7525;
    background: #fff5d9;
    padding: 6px 10px;
    border-radius: 20px;
}

/* AIOA */

.assistente {
    margin-top: 38px;
    padding: 29px;
    background: linear-gradient(115deg, #0b203c, #173c68);
    border-left: 4px solid #d6ad48;
    border-radius: 12px;
    color: white;
}

.assistente h2 {
    font-size: 20px;
    margin-bottom: 10px;
}

.assistente p {
    color: #d0d9e5;
    font-size: 13px;
    line-height: 1.7;
    max-width: 750px;
}

.assistente .estado {
    background: rgba(255,255,255,.12);
    color: #f1d38a;
}

/* RODAPÉ */

.rodape {
    text-align: center;
    padding: 27px;
    color: #8995a6;
    font-size: 11px;
    margin-top: 20px;
}

/* TABLETS */

@media (max-width: 1000px) {
    .servicos {
        grid-template-columns: repeat(2, 1fr);
    }

    .noticias {
        grid-template-columns: repeat(2, 1fr);
    }

    .carrossel {
        height: 470px;
    }

    .slide-texto h2 {
        font-size: 35px;
    }
}

/* TELEMÓVEIS */

@media (max-width: 600px) {

    .topo {
        padding: 15px 5%;
    }

    .logo {
        font-size: 19px;
    }

    .topo-direita {
        gap: 10px;
    }

    .topo-direita a {
        font-size: 11px;
    }

    .conteudo {
        padding: 16px 4%;
    }

    .boas-vindas {
        padding: 17px;
        margin-bottom: 14px;
    }

    .boas-vindas h1 {
        font-size: 19px;
    }

    .boas-vindas p {
        font-size: 11px;
        line-height: 1.5;
    }

    .informacoes {
        gap: 7px;
        margin-top: 10px;
    }

    .informacoes div {
        font-size: 9px;
        padding: 7px 9px;
    }

    .carrossel {
        height: 390px;
        border-radius: 9px;
        margin-bottom: 30px;
    }

    .faixa-comunicados {
        height: 37px;
    }

    .faixa-etiqueta {
        padding: 0 9px;
        font-size: 8px;
    }

    .faixa-texto span {
        font-size: 10px;
        padding: 0 17px;
    }

    .slide-texto {
        left: 7%;
        right: 7%;
        bottom: 19%;
    }

    .slide-texto span {
        font-size: 9px;
    }

    .slide-texto h2 {
        font-size: 25px;
        margin: 10px 0;
    }

    .slide-texto p {
        font-size: 11px;
        line-height: 1.6;
    }

    .seta {
        width: 34px;
        height: 34px;
        font-size: 19px;
        top: 55%;
    }

    .seta.anterior {
        left: 9px;
    }

    .seta.proxima {
        right: 9px;
    }

    .indicadores {
        left: 7%;
        bottom: 15px;
    }

    .noticias,
    .servicos {
        grid-template-columns: 1fr;
    }

    .assistente {
        padding: 22px;
    }

    .titulo-secao {
        font-size: 19px;
    }
}
</style>
</head>

<body>

<header class="topo">

    <div class="logo">
        UNIKIVI <span>DIGITAL</span>
    </div>

    <div class="topo-direita">
        <a href="logout.php">Terminar sessão ↗</a>
    </div>

</header>

<main class="conteudo">

    <section class="boas-vindas">

        <div class="subtitulo">ÁREA DO ESTUDANTE</div>

        <h1>Bem-vindo(a), <?= htmlspecialchars($nome) ?>!</h1>

        <p>
            A sua universidade mais próxima de si.
            Consulte informações e acompanhe os seus assuntos académicos.
        </p>

        <div class="informacoes">

            <div>
                Matrícula:
                <strong><?= htmlspecialchars($matricula) ?></strong>
            </div>

            <div>
                Plataforma:
                <strong>UNIKIVI DIGITAL</strong>
            </div>

        </div>

    </section>

    <!-- CARROSSEL DE FOTOGRAFIAS -->

    <section class="carrossel" id="carrossel">

        <!-- FAIXA DE INFORMAÇÕES EM MOVIMENTO -->

        <div class="faixa-comunicados">

            <div class="faixa-etiqueta">
                <span>ÚLTIMAS INFORMAÇÕES</span>
            </div>

            <div class="faixa-movimento">

                <div class="faixa-texto">

                    <span>◆ UNIKIVI DIGITAL — A universidade mais próxima de si.</span>

                    <span>◆ Consulte as suas notas através da plataforma.</span>

                    <span>◆ Acompanhe os avisos e informações académicas.</span>

                    <span>◆ Conheça as oportunidades de bolsas de estudo.</span>

                    <span>◆ UNIKIVI DIGITAL — A universidade mais próxima de si.</span>

                    <span>◆ Consulte as suas notas através da plataforma.</span>

                    <span>◆ Acompanhe os avisos e informações académicas.</span>

                    <span>◆ Conheça as oportunidades de bolsas de estudo.</span>

                </div>

            </div>

        </div>

        <?php foreach ($imagens as $indice => $imagem): ?>

            <div class="slide <?= $indice === 0 ? 'ativo' : '' ?>">

                <img
                    src="<?= htmlspecialchars($imagem) ?>"
                    alt="Imagem institucional UNIKIVI"
                >

                <div class="slide-texto">

                    <span>UNIVERSIDADE KIMPA VITA</span>

                    <h2>
                        Conhecimento, inovação e futuro
                    </h2>

                    <p>
                        UNIKIVI DIGITAL: uma nova forma de aproximar
                        os estudantes dos serviços e informações académicas.
                    </p>

                </div>

            </div>

        <?php endforeach; ?>

        <button class="seta anterior" type="button" onclick="mudarSlide(-1)" aria-label="Fotografia anterior">
            &#10094;
        </button>

        <button class="seta proxima" type="button" onclick="mudarSlide(1)" aria-label="Próxima fotografia">
            &#10095;
        </button>

        <div class="indicadores">

            <?php foreach ($imagens as $indice => $imagem): ?>

                <button
                    type="button"
                    class="indicador <?= $indice === 0 ? 'ativo' : '' ?>"
                    onclick="irParaSlide(<?= $indice ?>)"
                    aria-label="Ir para fotografia <?= $indice + 1 ?>"
                ></button>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- NOTÍCIAS E OPORTUNIDADES -->

    <h2 class="titulo-secao">Notícias e oportunidades</h2>

    <p class="subtitulo-secao">
        Acompanhe informações e novidades de interesse académico.
    </p>

    <section class="noticias">

        <article class="noticia">

            <div class="noticia-topo cor-azul">🏛️</div>

            <small>Informação institucional</small>

            <h3>Notícias da Universidade</h3>

            <p>
                Espaço destinado à divulgação de comunicados,
                novidades e informações da Universidade Kimpa Vita.
            </p>

            <span class="estado">Área demonstrativa</span>

        </article>

        <article class="noticia">

            <div class="noticia-topo cor-dourada">🎓</div>

            <small>Oportunidades</small>

            <h3>Bolsas de estudo</h3>

            <p>
                Acompanhe informações sobre oportunidades de bolsas,
                candidaturas e programas de apoio aos estudantes.
            </p>

            <span class="estado">Área demonstrativa</span>

        </article>

        <article class="noticia">

            <div class="noticia-topo cor-verde">📢</div>

            <small>Comunicados</small>

            <h3>Avisos académicos</h3>

            <p>
                Consulte futuramente avisos sobre matrículas,
                exames, actividades e outros assuntos académicos.
            </p>

            <span class="estado">Área demonstrativa</span>

        </article>

    </section>

    <!-- SERVIÇOS ACADÉMICOS -->

    <h2 class="titulo-secao">Serviços académicos</h2>

    <p class="subtitulo-secao">
        Aceda aos principais serviços disponibilizados pela plataforma.
    </p>

    <section class="servicos">

        <a href="consultar_notas.php" class="cartao-link">

            <div class="cartao">

                <div class="icone">📚</div>

                <h3>Consultar notas</h3>

                <p>
                    Consulte as suas disciplinas e acompanhe
                    o seu aproveitamento académico.
                </p>

                <span class="estado">Consultar agora</span>

            </div>

        </a>

        <div class="cartao">

            <div class="icone">💳</div>

            <h3>Pagamentos</h3>

            <p>
                Consulte informações demonstrativas sobre
                pagamentos académicos.
            </p>

            <span class="estado">Em desenvolvimento</span>

        </div>

        <div class="cartao">

            <div class="icone">📝</div>

            <h3>Pedidos académicos</h3>

            <p>
                Conheça os procedimentos para solicitar
                documentos académicos.
            </p>

            <span class="estado">Em desenvolvimento</span>

        </div>

        <div class="cartao">

            <div class="icone">📅</div>

            <h3>Calendário académico</h3>

            <p>
                Consulte informações sobre actividades
                e períodos académicos.
            </p>

            <span class="estado">Em desenvolvimento</span>

        </div>

    </section>

    <!-- ASSISTENTE AIOA -->

    <section class="assistente">

        <h2>🤖 AIOA — Assistente Inteligente</h2>

        <p>
            O seu assistente de orientação académica estará disponível
            para responder às suas dúvidas e ajudar a encontrar informações
            sobre os serviços da universidade.
        </p>

        <span class="estado">
            Integração da inteligência artificial em preparação
        </span>

    </section>

</main>

<footer class="rodape">
    © 2026 UNIKIVI DIGITAL · Plataforma de orientação académica
</footer>

<script>

// CONTROLO DO CARROSSEL

let slideAtual = 0;

const slides = document.querySelectorAll(".slide");
const indicadores = document.querySelectorAll(".indicador");

let intervaloCarrossel;

function mostrarSlide(indice) {

    slides.forEach(slide => {
        slide.classList.remove("ativo");
    });

    indicadores.forEach(indicador => {
        indicador.classList.remove("ativo");
    });

    slideAtual = (indice + slides.length) % slides.length;

    slides[slideAtual].classList.add("ativo");
    indicadores[slideAtual].classList.add("ativo");
}

function mudarSlide(direcao) {

    mostrarSlide(slideAtual + direcao);

    reiniciarIntervalo();
}

function irParaSlide(indice) {

    mostrarSlide(indice);

    reiniciarIntervalo();
}

function iniciarIntervalo() {

    intervaloCarrossel = setInterval(() => {

        mostrarSlide(slideAtual + 1);

    }, 6000);

}

function reiniciarIntervalo() {

    clearInterval(intervaloCarrossel);

    iniciarIntervalo();

}

iniciarIntervalo();

</script>


<script src="https://cdn.botpress.cloud/webchat/v3.7/inject.js"></script>
<script src="https://files.bpcontent.cloud/2026/12/03/13/20261203132204-1MIMQ7IM.js" defer></script>

</body>
</html>
