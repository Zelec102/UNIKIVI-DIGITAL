
<?php
session_start();
require_once "config/conexao.php";

// Proteger a página
if (!isset($_SESSION["funcionario_id"])) {
    header("Location: login_funcionario.php");
    exit();
}

$mensagem = "";
$tipo = "";

// Processar publicação ou retirada da publicação
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nota_id = (int) ($_POST["nota_id"] ?? 0);
    $acao = $_POST["acao"] ?? "";

    if ($nota_id > 0 && in_array($acao, ["publicar", "retirar"], true)) {

        $estado = ($acao === "publicar") ? 1 : 0;

        $sql = "UPDATE notas_demo SET publicada = ? WHERE id = ?";
        $consulta = $conexao->prepare($sql);
        $consulta->execute([$estado, $nota_id]);

        if ($consulta->rowCount() > 0) {
            $mensagem = $estado
                ? "Avaliação publicada com sucesso!"
                : "Publicação retirada com sucesso!";
            $tipo = "sucesso";
        } else {
            $mensagem = "Não houve alteração. Verifique se a avaliação existe ou se já está nesse estado.";
            $tipo = "aviso";
        }

    } else {
        $mensagem = "Dados inválidos.";
        $tipo = "erro";
    }
}

// Buscar avaliações e respectivos estudantes
$sql = "SELECT
            n.id,
            n.disciplina,
            n.avaliacao,
            n.nota,
            n.ano_academico,
            n.publicada,
            e.nome,
            e.numero_matricula
        FROM notas_demo n
        INNER JOIN estudantes e ON n.estudante_id = e.id
        ORDER BY n.id DESC";

$consulta = $conexao->query($sql);
$notas = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Publicação de Notas | UNIKIVI DIGITAL</title>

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
    gap: 12px;
}

.topo h2 {
    color: #d6ad57;
}

.voltar {
    color: white;
    text-decoration: none;
    font-size: 14px;
}

.conteudo {
    max-width: 1150px;
    margin: 40px auto;
    padding: 0 20px;
}

h1 {
    color: #142442;
    margin-bottom: 10px;
}

.descricao {
    color: #777;
    margin-bottom: 25px;
    line-height: 1.5;
}

.mensagem {
    padding: 13px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 14px;
}

.sucesso {
    background: #e4f6e9;
    color: #17652e;
}

.erro {
    background: #ffe8e8;
    color: #a00000;
}

.aviso {
    background: #fff3d9;
    color: #805900;
}

.tabela-container {
    background: white;
    border-radius: 10px;
    padding: 20px;
    overflow-x: auto;
    box-shadow: 0 4px 18px rgba(0,0,0,.05);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

th, td {
    padding: 15px 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
    font-size: 13px;
}

th {
    background: #f7f8fa;
    color: #142442;
}

.estado {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.publicada {
    background: #e4f6e9;
    color: #17652e;
}

.pendente {
    background: #fff3d9;
    color: #805900;
}

button {
    border: none;
    padding: 9px 13px;
    border-radius: 5px;
    color: white;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}

.btn-publicar {
    background: #21864a;
}

.btn-retirar {
    background: #b94a48;
}

button:hover {
    opacity: .85;
}

.vazio {
    text-align: center;
    padding: 30px;
    color: #777;
}

@media(max-width: 600px) {
    .topo {
        padding: 18px 5%;
    }
}
</style>
</head>

<body>

<header class="topo">
    <h2>UNIKIVI DIGITAL</h2>

    <a href="painel_funcionario.php" class="voltar">
        Voltar ao painel
    </a>
</header>

<main class="conteudo">

    <h1>Gestão e Publicação de Notas</h1>

    <p class="descricao">
        Consulte as avaliações lançadas e controle
        quais estão disponíveis para os estudantes.
    </p>

    <?php if (!empty($mensagem)): ?>
        <div class="mensagem <?= htmlspecialchars($tipo) ?>">
            <?= htmlspecialchars($mensagem) ?>
        </div>
    <?php endif; ?>

    <div class="tabela-container">

        <?php if (count($notas) > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>Estudante</th>
                    <th>Matrícula</th>
                    <th>Disciplina</th>
                    <th>Avaliação</th>
                    <th>Nota</th>
                    <th>Ano</th>
                    <th>Estado</th>
                    <th>Acção</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($notas as $nota): ?>

                <tr>
                    <td><?= htmlspecialchars($nota["nome"]) ?></td>

                    <td><?= htmlspecialchars($nota["numero_matricula"]) ?></td>

                    <td><?= htmlspecialchars($nota["disciplina"]) ?></td>

                    <td><?= htmlspecialchars($nota["avaliacao"]) ?></td>

                    <td><?= number_format((float)$nota["nota"], 2, ",", ".") ?></td>

                    <td><?= htmlspecialchars($nota["ano_academico"]) ?></td>

                    <td>
                        <?php if ($nota["publicada"]): ?>
                            <span class="estado publicada">
                                Publicada
                            </span>
                        <?php else: ?>
                            <span class="estado pendente">
                                Não publicada
                            </span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <form method="POST" action="publicar_notas.php">

                            <input
                                type="hidden"
                                name="nota_id"
                                value="<?= (int)$nota["id"] ?>"
                            >

                            <?php if ($nota["publicada"]): ?>

                                <button
                                    type="submit"
                                    name="acao"
                                    value="retirar"
                                    class="btn-retirar"
                                >
                                    Retirar
                                </button>

                            <?php else: ?>

                                <button
                                    type="submit"
                                    name="acao"
                                    value="publicar"
                                    class="btn-publicar"
                                >
                                    Publicar
                                </button>

                            <?php endif; ?>

                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

        <?php else: ?>

            <div class="vazio">
                Ainda não existem avaliações lançadas.
            </div>

        <?php endif; ?>

    </div>

</main>

</body>
</html>
