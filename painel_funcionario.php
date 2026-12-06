
<?php
session_start();

if (!isset($_SESSION["funcionario_id"])) {
    header("Location: login_funcionario.php");
    exit();
}

$nome = $_SESSION["nome_funcionario"];
$cargo = $_SESSION["cargo_funcionario"];
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Painel do Funcionário | UNIKIVI DIGITAL</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f3f5f9;
    color: #24334d;
}

.topo {
    background: #101b35;
    color: white;
    padding: 22px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.topo h2 {
    color: #d6ad57;
}

.sair {
    color: white;
    text-decoration: none;
    background: #c49b42;
    padding: 11px 20px;
    border-radius: 5px;
    font-size: 14px;
}

.conteudo {
    padding: 45px 6%;
}

.bemvindo {
    margin-bottom: 35px;
}

.bemvindo h1 {
    font-size: 27px;
    margin-bottom: 10px;
}

.bemvindo p {
    color: #777;
    line-height: 1.6;
}

.cartoes {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 22px;
}

.cartao {
    background: white;
    padding: 28px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,.06);
    border-top: 4px solid #c49b42;
}

.cartao h3 {
    margin-bottom: 12px;
    color: #142442;
}

.cartao p {
    color: #777;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 20px;
}

.cartao a {
    display: inline-block;
    text-decoration: none;
    background: #142442;
    color: white;
    padding: 11px 18px;
    border-radius: 5px;
    font-size: 13px;
}

.cartao a:hover {
    background: #c49b42;
}

.rodape {
    text-align: center;
    padding: 25px;
    color: #888;
    font-size: 13px;
}
</style>
</head>

<body>

<header class="topo">

    <h2>UNIKIVI DIGITAL</h2>

    <a href="logout_funcionario.php" class="sair">
        Terminar sessão
    </a>

</header>

<main class="conteudo">

    <section class="bemvindo">

        <h1>Bem-vindo(a), <?= htmlspecialchars($nome) ?>!</h1>

        <p>
            Área de gestão dos serviços académicos.<br>
            Cargo: <?= htmlspecialchars($cargo) ?>
        </p>

    </section>

    <section class="cartoes">

        <div class="cartao">
            <h3>Lançamento de Notas</h3>

            <p>
                Registar as notas da P1, P2 e Exame
                dos estudantes.
            </p>

            <a href="lancar_nota.php">
                Lançar notas
            </a>
        </div>

        <div class="cartao">
            <h3>Consultar Estudantes</h3>

            <p>
                Consultar os estudantes registados
                na plataforma.
            </p>

            <a href="consultar_estudantes.php">
                Ver estudantes
            </a>
        </div>

        <div class="cartao">
            <h3>Gestão de Pedidos</h3>

            <p>
                Acompanhar os pedidos e solicitações
                dos estudantes.
            </p>

            <a href="gerir_pedidos.php">
                Gerir pedidos
            </a>
        </div>
<div class="cartao">
    <h3>Publicação de Notas</h3>

    <p>
        Gerir e disponibilizar as avaliações
        para consulta dos estudantes.
    </p>

    <a href="publicar_notas.php">
        Gerir publicações
    </a>
</div>
    </section>

</main>

<footer class="rodape">
    UNIKIVI DIGITAL — Área dos Funcionários
</footer>

</body>
</html>
