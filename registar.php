
<?php
session_start();
require_once "config/conexao.php";

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php?modo=cadastro");
    exit();
}

// Receber os dados
$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
$confirmarSenha = $_POST["confirmar_senha"] ?? "";

// Função para regressar com mensagem de erro
function erroCadastro($mensagem) {
    $_SESSION["erro_cadastro"] = $mensagem;
    header("Location: index.php?modo=cadastro");
    exit();
}

// Validar campos
if (
    empty($nome) ||
    empty($email) ||
    empty($senha) ||
    empty($confirmarSenha)
) {
    erroCadastro("Preenche todos os campos.");
}

// Validar email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    erroCadastro("Introduz um endereço de e-mail válido.");
}

// Validar palavra-passe
if (strlen($senha) < 8) {
    erroCadastro("A palavra-passe deve ter pelo menos 8 caracteres.");
}

// Confirmar palavra-passe
if ($senha !== $confirmarSenha) {
    erroCadastro("As palavras-passe não coincidem.");
}

try {

    $conexao->beginTransaction();

    // Verificar se o email já está registado
    $consulta = $conexao->prepare("
        SELECT id
        FROM estudantes
        WHERE email = ?
        LIMIT 1
    ");

    $consulta->execute([$email]);

    if ($consulta->fetch()) {
        $conexao->rollBack();
        erroCadastro("Este endereço de e-mail já está registado.");
    }

    // Procurar estudante na lista oficial do terceiro ano
    $consulta = $conexao->prepare("
        SELECT id, nome, numero_matricula, email, senha
        FROM estudantes
        WHERE LOWER(TRIM(nome)) = LOWER(TRIM(?))
        AND curso = 'Engenharia Informática'
        AND ano_curricular = 3
        LIMIT 2
        FOR UPDATE
    ");

    $consulta->execute([$nome]);
    $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);

    // Verificar se o nome existe
    if (count($resultados) === 0) {
        $conexao->rollBack();
        erroCadastro(
            "O nome não foi encontrado na lista dos estudantes do terceiro ano. Confirma o nome completo."
        );
    }

    // Evitar associação errada em caso de nomes repetidos
    if (count($resultados) > 1) {
        $conexao->rollBack();
        erroCadastro(
            "Existem estudantes com nomes iguais. Contacta os Serviços Académicos para validar a tua conta."
        );
    }

    $estudante = $resultados[0];

    // Verificar se o estudante já tem conta
    if (
        !empty($estudante["numero_matricula"]) ||
        !empty($estudante["email"]) ||
        !empty($estudante["senha"])
    ) {
        $conexao->rollBack();
        erroCadastro("Este estudante já possui uma conta no portal.");
    }

    // Gerar matrícula fictícia automaticamente
    // Procurar o maior número já atribuído no formato 2026XXX
    $consulta = $conexao->query("
        SELECT MAX(CAST(numero_matricula AS UNSIGNED))
        FROM estudantes
        WHERE numero_matricula REGEXP '^2026[0-9]+$'
        FOR UPDATE
    ");

    $ultimoNumero = (int) $consulta->fetchColumn();

    $novaMatricula = (string) max(2026000, $ultimoNumero) + 1;

    // Proteger a palavra-passe
    $senhaProtegida = password_hash($senha, PASSWORD_DEFAULT);

    // Actualizar o estudante já existente
    $actualizar = $conexao->prepare("
        UPDATE estudantes
        SET numero_matricula = ?,
            email = ?,
            senha = ?
        WHERE id = ?
    ");

    $actualizar->execute([
        $novaMatricula,
        $email,
        $senhaProtegida,
        $estudante["id"]
    ]);

    $conexao->commit();

    // Guardar mensagem e matrícula para apresentar no portal
    $_SESSION["sucesso_cadastro"] =
        "Conta criada com sucesso! A tua matrícula fictícia é: " . $novaMatricula;

    // Abrir início de sessão
    header("Location: index.php?modo=login");
    exit();

} catch (PDOException $erro) {

    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }

    $_SESSION["erro_cadastro"] =
        "Não foi possível concluir o cadastro. Verifica os dados e tenta novamente.";

    header("Location: index.php?modo=cadastro");
    exit();
}
?>
