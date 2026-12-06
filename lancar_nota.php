

<?php
session_start();

require_once "config/conexao.php";

// Proteger a página: apenas funcionários autenticados
if (!isset($_SESSION["funcionario_id"])) {
    header("Location: login_funcionario.php");
    exit;
}

$funcionario_id = $_SESSION["funcionario_id"];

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

$disciplina = $_POST["disciplina"] ?? $_GET["disciplina"] ?? "";
$ano_academico = $_POST["ano_academico"] ?? $_GET["ano_academico"] ?? "2026/2027";

$mensagem = "";
$tipo_mensagem = "";

// Processar o lançamento colectivo
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!in_array($disciplina, $disciplinas, true)) {
        $mensagem = "Seleccione uma disciplina válida.";
        $tipo_mensagem = "erro";

    } elseif (!preg_match('/^\d{4}\/\d{4}$/', $ano_academico)) {
        $mensagem = "Introduza o ano académico no formato 2026/2027.";
        $tipo_mensagem = "erro";

    } else {

        try {
            // Obter apenas os estudantes oficiais do 3.º ano
            $consultaEstudantes = $conexao->prepare("
                SELECT id
                FROM estudantes
                WHERE curso = ?
                AND ano_curricular = 3
            ");

            $consultaEstudantes->execute(["Engenharia Informática"]);
            $idsEstudantes = $consultaEstudantes->fetchAll(PDO::FETCH_COLUMN);

            $conexao->beginTransaction();

            $consultaExistente = $conexao->prepare("
                SELECT id
                FROM notas_demo
                WHERE estudante_id = ?
                AND disciplina = ?
                AND ano_academico = ?
                AND avaliacao = ?
                ORDER BY id DESC
                LIMIT 1
            ");

            $actualizar = $conexao->prepare("
                UPDATE notas_demo
                SET nota = ?,
                    funcionario_id = ?,
                    publicada = 0
                WHERE id = ?
            ");

            $inserir = $conexao->prepare("
                INSERT INTO notas_demo
                (estudante_id, disciplina, nota, ano_academico,
                 avaliacao, funcionario_id, publicada)
                VALUES (?, ?, ?, ?, ?, ?, 0)
            ");

            $quantidade = 0;
            $notasRecebidas = $_POST["notas"] ?? [];

            foreach ($idsEstudantes as $idEstudante) {

                foreach ($avaliacoes as $avaliacao) {

                    $valor = $notasRecebidas[$idEstudante][$avaliacao] ?? "";

                    // Campos vazios não alteram notas já existentes
                    if ($valor === "") {
                        continue;
                    }

                    if (!is_numeric($valor) || $valor < 0 || $valor > 20) {
                        throw new Exception(
                            "Existe uma nota inválida. Todas as notas devem estar entre 0 e 20."
                        );
                    }

                    $nota = (float) $valor;

                    $consultaExistente->execute([
                        $idEstudante,
                        $disciplina,
                        $ano_academico,
                        $avaliacao
                    ]);

                    $registo = $consultaExistente->fetch(PDO::FETCH_ASSOC);

                    if ($registo) {
                        $actualizar->execute([
                            $nota,
                            $funcionario_id,
                            $registo["id"]
                        ]);
                    } else {
                        $inserir->execute([
                            $idEstudante,
                            $disciplina,
                            $nota,
                            $ano_academico,
                            $avaliacao,
                            $funcionario_id
                        ]);
                    }

                    $quantidade++;
                }
            }

            $conexao->commit();

            header(
                "Location: lancar_nota.php?disciplina=" .
                urlencode($disciplina) .
                "&ano_academico=" .
                urlencode($ano_academico) .
                "&sucesso=" . $quantidade
            );
            exit;

        } catch (Exception $erro) {

            if ($conexao->inTransaction()) {
                $conexao->rollBack();
            }

            $mensagem = $erro->getMessage();
            $tipo_mensagem = "erro";
        }
    }
}

// Mensagem de sucesso após guardar
if (isset($_GET["sucesso"])) {
    $quantidade = (int) $_GET["sucesso"];
    $mensagem = $quantidade . " lançamento(s) guardado(s) com sucesso! As notas continuam por publicar.";
    $tipo_mensagem = "sucesso";
}

// Buscar estudantes do terceiro ano
$consulta = $conexao->prepare("
    SELECT id, nome
    FROM estudantes
    WHERE curso = ?
    AND ano_curricular = 3
    ORDER BY nome ASC
");

$consulta->execute(["Engenharia Informática"]);
$estudantes = $consulta->fetchAll(PDO::FETCH_ASSOC);

// Buscar notas já lançadas para a disciplina e ano escolhidos
$notasExistentes = [];

if (in_array($disciplina, $disciplinas, true)) {

    $consultaNotas = $conexao->prepare("
        SELECT estudante_id, avaliacao, nota
        FROM notas_demo
        WHERE disciplina = ?
        AND ano_academico = ?
        ORDER BY id DESC
    ");

    $consultaNotas->execute([$disciplina, $ano_academico]);

    foreach ($consultaNotas->fetchAll(PDO::FETCH_ASSOC) as $registo) {

        $id = $registo["estudante_id"];
        $avaliacao = $registo["avaliacao"];

        if (!isset($notasExistentes[$id][$avaliacao])) {
            $notasExistentes[$id][$avaliacao] = $registo["nota"];
        }
    }
}

function h($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Lançamento de Notas | UNIKIVI DIGITAL</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: #f3f5fa;
    color: #17233d;
}

.topo {
    background: #101d38;
    color: white;
    padding: 23px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.topo h2 {
    font-size: 20px;
}

.topo span {
    color: #d7b76d;
    font-size: 13px;
}

.voltar {
    color: white;
    text-decoration: none;
    border: 1px solid #ffffff40;
    padding: 10px 16px;
    border-radius: 8px;
    font-size: 13px;
}

.container {
    width: 94%;
    max-width: 1400px;
    margin: 35px auto;
}

.cabecalho {
    margin-bottom: 25px;
}

.cabecalho h1 {
    font-size: 26px;
    margin-bottom: 7px;
}

.cabecalho p {
    color: #748096;
    font-size: 14px;
}

.filtros {
    background: white;
    padding: 23px;
    border-radius: 13px;
    box-shadow: 0 5px 20px #182b4810;
    display: grid;
    grid-template-columns: 2fr 1fr auto;
    gap: 18px;
    align-items: end;
    margin-bottom: 22px;
}

.campo label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 8px;
}

.campo select,
.campo input {
    width: 100%;
    padding: 12px;
    border: 1px solid #dce2ec;
    border-radius: 8px;
    outline: none;
    font-family: inherit;
    background: white;
}

.campo select:focus,
.campo input:focus {
    border-color: #c39b45;
}

.btn {
    border: none;
    background: #c49b48;
    color: #101d38;
    padding: 13px 22px;
    border-radius: 8px;
    font-weight: 800;
    cursor: pointer;
    font-family: inherit;
}

.btn:hover {
    background: #d8b66f;
}

.aviso {
    padding: 15px 18px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 14px;
}

.sucesso {
    background: #e5f7ed;
    color: #176b3a;
}

.erro {
    background: #ffe9e9;
    color: #a32626;
}

.info {
    background: #e9f0ff;
    color: #284d91;
    padding: 14px 17px;
    border-radius: 9px;
    font-size: 13px;
    margin-bottom: 20px;
}

.tabela-container {
    background: white;
    border-radius: 13px;
    box-shadow: 0 5px 20px #182b4810;
    overflow: hidden;
}

.tabela-topo {
    padding: 20px 23px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #edf0f5;
}

.tabela-topo h3 {
    font-size: 17px;
}

.total {
    background: #edf2fb;
    color: #28436e;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th {
    background: #f7f8fb;
    padding: 15px 12px;
    font-size: 12px;
    text-align: center;
    color: #56647c;
}

th:first-child {
    text-align: left;
    padding-left: 23px;
    width: 38%;
}

td {
    padding: 11px 12px;
    border-top: 1px solid #edf0f5;
    text-align: center;
}

td:first-child {
    text-align: left;
    padding-left: 23px;
    font-size: 13px;
    font-weight: 600;
}

td input {
    width: 75px;
    padding: 10px 5px;
    text-align: center;
    border: 1px solid #dce2ec;
    border-radius: 7px;
    outline: none;
    font-family: inherit;
}

td input:focus {
    border-color: #c49b48;
    background: #fffdf7;
}

.numero {
    color: #a0a9b8;
    font-size: 11px;
    margin-right: 7px;
}

.acoes {
    padding: 20px;
    display: flex;
    justify-content: flex-end;
    border-top: 1px solid #edf0f5;
}

.sem-estudantes {
    text-align: center;
    padding: 40px;
    color: #748096;
}

@media(max-width: 750px) {
    .filtros {
        grid-template-columns: 1fr;
    }

    .topo {
        flex-direction: column;
        align-items: flex-start;
    }

    .container {
        width: 96%;
    }
}
</style>
</head>

<body>

<header class="topo">
    <div>
        <h2>UNIKIVI DIGITAL</h2>
        <span>Área dos Serviços Académicos</span>
    </div>

    <a href="painel_funcionario.php" class="voltar">
        ← Voltar ao painel
    </a>
</header>

<main class="container">

    <div class="cabecalho">
        <h1>Lançamento colectivo de notas</h1>
        <p>Registe as avaliações dos estudantes do 3.º ano de Engenharia Informática.</p>
    </div>

    <?php if ($mensagem): ?>
        <div class="aviso <?= h($tipo_mensagem) ?>">
            <?= h($mensagem) ?>
        </div>
    <?php endif; ?>

    <form method="GET" class="filtros">

        <div class="campo">
            <label>Disciplina</label>

            <select name="disciplina" required>
                <option value="">Seleccione uma disciplina</option>

                <?php foreach ($disciplinas as $d): ?>
                    <option value="<?= h($d) ?>"
                        <?= $disciplina === $d ? "selected" : "" ?>>
                        <?= h($d) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo">
            <label>Ano académico</label>
            <input
                type="text"
                name="ano_academico"
                value="<?= h($ano_academico) ?>"
                placeholder="2026/2027"
                pattern="\d{4}/\d{4}"
                required
            >
        </div>

        <button type="submit" class="btn">
            Carregar pauta
        </button>

    </form>

    <div class="info">
        <strong>Importante:</strong> preencha apenas as avaliações já realizadas.
        Os campos vazios não alteram notas anteriormente lançadas.
        Todas as alterações guardadas ficam por publicar.
    </div>

    <?php if ($disciplina && in_array($disciplina, $disciplinas, true)): ?>

        <form method="POST">

            <input type="hidden" name="disciplina" value="<?= h($disciplina) ?>">
            <input type="hidden" name="ano_academico" value="<?= h($ano_academico) ?>">

            <div class="tabela-container">

                <div class="tabela-topo">
                    <h3><?= h($disciplina) ?></h3>

                    <span class="total">
                        <?= count($estudantes) ?> estudantes
                    </span>
                </div>

                <?php if (count($estudantes) > 0): ?>

                    <div style="overflow-x:auto;">
                        <table>

                            <thead>
                                <tr>
                                    <th>Nome do estudante</th>
                                    <th>P1</th>
                                    <th>P2</th>
                                    <th>Exame</th>
                                    <th>Recurso</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php foreach ($estudantes as $indice => $estudante): ?>

                                <tr>
                                    <td>
                                        <span class="numero"><?= $indice + 1 ?>.</span>
                                        <?= h($estudante["nome"]) ?>
                                    </td>

                                    <?php foreach ($avaliacoes as $avaliacao): ?>

                                        <td>
                                            <input
                                                type="number"
                                                name="notas[<?= (int)$estudante['id'] ?>][<?= h($avaliacao) ?>]"
                                                min="0"
                                                max="20"
                                                step="0.01"
                                                placeholder="—"
                                                value="<?= h($notasExistentes[$estudante['id']][$avaliacao] ?? '') ?>"
                                            >
                                        </td>

                                    <?php endforeach; ?>
                                </tr>

                            <?php endforeach; ?>

                            </tbody>

                        </table>
                    </div>

                    <div class="acoes">
                        <button type="submit" class="btn">
                            Guardar todas as notas
                        </button>
                    </div>

                <?php else: ?>

                    <div class="sem-estudantes">
                        Não foram encontrados estudantes do 3.º ano.
                    </div>

                <?php endif; ?>

            </div>

        </form>

    <?php else: ?>

        <div class="tabela-container">
            <div class="sem-estudantes">
                <h3>Seleccione uma disciplina</h3>
                <p>Depois de carregar a pauta, os estudantes aparecerão nesta área.</p>
            </div>
        </div>

    <?php endif; ?>

</main>

</body>
</html>
