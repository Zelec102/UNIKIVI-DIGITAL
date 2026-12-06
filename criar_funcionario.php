
<?php
require_once "config/conexao.php";

$nome = "Funcionário de Teste";
$email = "funcionario@unikivi.test";
$senha = password_hash("Funcionario@2026", PASSWORD_DEFAULT);
$cargo = "Serviços Académicos";

// Verificar se a conta já existe
$verificar = $conexao->prepare(
    "SELECT id FROM funcionarios WHERE email = ?"
);
$verificar->execute([$email]);

if ($verificar->fetch()) {
    echo "A conta de funcionário já existe!";
} else {
    $sql = "INSERT INTO funcionarios (nome, email, senha, cargo)
            VALUES (?, ?, ?, ?)";

    $inserir = $conexao->prepare($sql);
    $inserir->execute([$nome, $email, $senha, $cargo]);

    echo "Funcionário de teste criado com sucesso!";
}
?>
