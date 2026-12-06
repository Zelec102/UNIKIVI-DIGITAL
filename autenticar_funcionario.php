
<?php
session_start();
require_once "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    $sql = "SELECT * FROM funcionarios WHERE email = ?";
    $consulta = $conexao->prepare($sql);
    $consulta->execute([$email]);

    $funcionario = $consulta->fetch(PDO::FETCH_ASSOC);

    if (
        $funcionario &&
        password_verify($senha, $funcionario["senha"])
    ) {

        session_regenerate_id(true);

        $_SESSION["funcionario_id"] = $funcionario["id"];
        $_SESSION["nome_funcionario"] = $funcionario["nome"];
        $_SESSION["cargo_funcionario"] = $funcionario["cargo"];

        header("Location: painel_funcionario.php");
        exit();

    } else {

        $_SESSION["erro_funcionario"] =
            "E-mail ou palavra-passe incorrecta.";

        header("Location: login_funcionario.php");
        exit();
    }

} else {
    header("Location: login_funcionario.php");
    exit();
}
?>
