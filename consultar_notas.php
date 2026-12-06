
<?php
session_start();

if (!isset($_SESSION["estudante_id"])) {
    header("Location: index.php?modo=login");
    exit();
}

require_once "config/conexao.php";

$estudante_id = $_SESSION["estudante_id"];
$nome_estudante = $_SESSION["nome_estudante"] ?? "Estudante";

$disciplinas = [
    "Inteligência Artificial I",
    "SGBD I",
    "Gestão de Projetos I",
    "Administração de Redes I",
    "Linguagem de Programação V",
    "Prática",
    "Pesquisa Operacional I",
    "Algoritmo Avançado",
    "P.O.O I"
];

$avaliacoes = ["P1", "P2", "Exame", "Recurso"];

// Preparar a estrutura para todas as disciplinas
$notas = [];

foreach ($disciplinas as $disciplina) {
    $notas[$disciplina] = [
        "P1" => "—",
        "P2" => "—",
        "Exame" => "—",
        "Recurso" => "—"
    ];
}

$ano_academico = null;

try {
    // Identificar o ano académico da última nota publicada
    $sqlAno = "SELECT ano_academico
               FROM notas_demo
               WHERE estudante_id = ? AND publicada = 1
               ORDER BY data_lancamento DESC
               LIMIT 1";

    $consultaAno = $conexao->prepare($sqlAno);
    $consultaAno->execute([$estudante_id]);

    $ano_academico = $consultaAno->fetchColumn();

    // Buscar apenas as notas publicadas do estudante
    if ($ano_academico !== false && $ano_academico !== null) {

        $sql = "SELECT disciplina, avaliacao, nota
                FROM notas_demo
                WHERE estudante_id = ?
                AND publicada = 1
                AND ano_academico = ?
                ORDER BY data_lancamento DESC";

        $consulta = $conexao->prepare($sql);
        $consulta->execute([$estudante_id, $ano_academico]);

        while ($linha = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $disciplina = $linha["disciplina"];
            $avaliacao = $linha["avaliacao"];

            if (
                isset($notas[$disciplina]) &&
                in_array($avaliacao, $avaliacoes, true) &&
                $notas[$disciplina][$avaliacao] === "—"
            ) {
                $notas[$disciplina][$avaliacao] = number_format(
                    (float) $linha["nota"],
                    2,
                    ",",
                    ""
                );
            }
        }
    }

} catch (PDOException $erro) {
    $mensagem_erro = "Não foi possível carregar as notas. Tenta novamente.";
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Consultar Notas | UNIKIVI DIGITAL</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: #f3f5f9;
    color: #17233c;
}

.topo {
    background: #101d36;
    color: white;
    padding: 22px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.logo {
    font-size: 21px;
    font-weight: 800;
    letter-spacing: .5px;
}

.logo span {
    color: #d9ad59;
}

.voltar {
    color: white;
    text-decoration: none;
    border: 1px solid #64718a;
    padding: 10px 17px;
    border-radius: 9px;
    font-size: 13px;
    transition: .3s;
}

.voltar:hover {
    background: #d9ad59;
    color: #101d36;
    border-color: #d9ad59;
}

.conteudo {
    max-width: 1250px;
    margin: 40px auto;
    padding: 0 22px;
    animation: aparecer .7s ease;
}

@keyframes aparecer {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.cabecalho {
    margin-bottom: 25px;
}

.cabecalho h1 {
    font-size: 29px;
    color: #14213d;
    margin-bottom: 8px;
}

.cabecalho p {
    color: #778197;
    font-size: 14px;
}

.resumo {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    background: white;
    border-radius: 15px;
    padding: 20px 24px;
    margin-bottom: 25px;
    box-shadow: 0 5px 20px rgba(20,33,61,.05);
}

.resumo small {
    color: #8992a4;
    display: block;
    margin-bottom: 5px;
}

.resumo strong {
    color: #17233c;
    font-size: 16px;
}

.ano {
    background: #fff5e3;
    color: #986a19;
    padding: 10px 15px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
}

.cartao {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 25px rgba(20,33,61,.05);
}

.cartao h2 {
    font-size: 18px;
    margin-bottom: 7px;
}

.descricao {
    color: #8992a4;
    font-size: 13px;
    margin-bottom: 22px;
}

.tabela-container {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

thead {
    background: #101d36;
    color: white;
}

th {
    padding: 16px 13px;
    font-size: 12px;
    text-align: center;
    font-weight: 700;
}

th:first-child {
    text-align: left;
    border-radius: 9px 0 0 0;
}

th:last-child {
    border-radius: 0 9px 0 0;
}

td {
    padding: 15px 13px;
    border-bottom: 1px solid #edf0f5;
    text-align: center;
    font-size: 13px;
}

td:first-child {
    text-align: left;
    font-weight: 700;
    color: #263550;
}

tbody tr {
    transition: .2s;
}

tbody tr:hover {
    background: #f8faff;
}

.nota {
    display: inline-block;
    min-width: 43px;
    padding: 7px 9px;
    border-radius: 7px;
    background: #edf7f1;
    color: #247447;
    font-weight: 800;
}

.sem-nota {
    color: #aab1bf;
    font-weight: 600;
}

.legenda {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-top: 22px;
    color: #7e899e;
    font-size: 12px;
}

.legenda span {
    display: flex;
    align-items: center;
    gap: 7px;
}

.ponto {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #247447;
}

.aviso {
    margin-top: 20px;
    padding: 14px 17px;
    border-radius: 9px;
    background: #f1f5fb;
    color: #59677e;
    font-size: 12px;
    line-height: 1.6;
}

.erro {
    padding: 15px;
    background: #fff0f0;
    color: #a52d2d;
    border-radius: 9px;
    margin-bottom: 20px;
}

footer {
    text-align: center;
    color: #929bad;
    font-size: 12px;
    padding: 25px;
}

@media(max-width: 600px) {
    .conteudo {
        margin-top: 25px;
    }

    .cabecalho h1 {
        font-size: 24px;
    }

    .cartao {
        padding: 17px;
    }
}
</style>
</head>

<body>

<header class="topo">
    <div class="logo">UNIKIVI <span>DIGITAL</span></div>

    <a href="painel_estudante.php" class="voltar">
        ← Voltar ao painel
    </a>
</header>

<main class="conteudo">

    <div class="cabecalho">
        <h1>Consulta de Notas</h1>
        <p>Acompanha o teu desempenho académico de forma simples e organizada.</p>
    </div>

    <section class="resumo">
        <div>
            <small>Estudante</small>
            <strong><?php echo htmlspecialchars($nome_estudante); ?></strong>
        </div>

        <div class="ano">
            <?php
            echo $ano_academico !== false && $ano_academico !== null
                ? "Ano académico: " . htmlspecialchars($ano_academico)
                : "Sem notas publicadas";
            ?>
        </div>
    </section>

    <?php if (isset($mensagem_erro)): ?>
        <div class="erro">
            <?php echo htmlspecialchars($mensagem_erro); ?>
        </div>
    <?php else: ?>

    <section class="cartao">

        <h2>Desempenho por disciplina</h2>

        <p class="descricao">
            As classificações são apresentadas depois de serem publicadas pelos serviços académicos.
        </p>

        <div class="tabela-container">
            <table>
                <thead>
                    <tr>
                        <th>Disciplina</th>
                        <th>P1</th>
                        <th>P2</th>
                        <th>Exame</th>
                        <th>Recurso</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($disciplinas as $disciplina): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($disciplina); ?></td>

                        <?php foreach ($avaliacoes as $avaliacao): ?>
                            <td>
                                <?php if ($notas[$disciplina][$avaliacao] !== "—"): ?>
                                    <span class="nota">
                                        <?php echo $notas[$disciplina][$avaliacao]; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="sem-nota">—</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>

                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="legenda">
            <span><i class="ponto"></i> Nota publicada</span>
            <span>— Nota ainda não disponível</span>
        </div>

        <div class="aviso">
            <strong>Nota importante:</strong>
            Esta área apresenta as classificações disponíveis na plataforma de demonstração UNIKIVI DIGITAL.
            Os dados não representam uma integração com o sistema académico oficial da Universidade Kimpa Vita.
        </div>

    </section>

    <?php endif; ?>

</main>

<footer>
    UNIKIVI DIGITAL © 2026 — Plataforma de apoio académico
</footer>

</body>
</html>
