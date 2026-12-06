
<?php
session_start();
require_once "config/conexao.php";

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php?modo=login");
    exit();
}

// Receber os dados
$matricula = trim($_POST["matricula"] ?? "");
$senha = $_POST["senha"] ?? "";

// Validar campos
if (empty($matricula) || empty($senha)) {
    $_SESSION["erro_login"] =
        "Introduz o número de matrícula e a palavra-passe.";

    header("Location: index.php?modo=login");
    exit();
}

try {

    // Procurar estudante pelo número de matrícula
    $sql = "SELECT id, nome, numero_matricula, email, senha
            FROM estudantes
            WHERE numero_matricula = ?
            LIMIT 1";

    $consulta = $conexao->prepare($sql);
    $consulta->execute([$matricula]);

    $estudante = $consulta->fetch(PDO::FETCH_ASSOC);

    // Verificar se o estudante existe e se a palavra-passe está correcta
    if (
        $estudante &&
        !empty($estudante["senha"]) &&
        password_verify($senha, $estudante["senha"])
    ) {

        // Renovar o identificador da sessão
        session_regenerate_id(true);

        // Guardar os dados do estudante na sessão
        $_SESSION["estudante_id"] = $estudante["id"];
        $_SESSION["nome_estudante"] = $estudante["nome"];
        $_SESSION["matricula"] = $estudante["numero_matricula"];
        $_SESSION["email_estudante"] = $estudante["email"];

        // Entrar no painel do estudante
        header("Location: painel_estudante.php");
        exit();

    } else {

        $_SESSION["erro_login"] =
            "Matrícula ou palavra-passe incorrecta.";

        header("Location: index.php?modo=login");
        exit();
    }

} catch (PDOException $erro) {

    $_SESSION["erro_login"] =
        "Não foi possível iniciar sessão. Tenta novamente.";

    header("Location: index.php?modo=login");
    exit();
}
?>
