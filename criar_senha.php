
<?php

require_once "config/conexao.php";

// Definir a palavra-passe de demonstração
$senha = "Joao@2026";

// Criar uma versão protegida da palavra-passe
$senha_protegida = password_hash($senha, PASSWORD_DEFAULT);

// Actualizar a palavra-passe do estudante demonstrativo
$sql = "UPDATE estudantes
        SET senha = ?
        WHERE numero_matricula = ?";

$consulta = $conexao->prepare($sql);

$consulta->execute([
    $senha_protegida,
    "2024119"
]);

if ($consulta->rowCount() > 0) {
    echo "Palavra-passe configurada com sucesso!";
} else {
    echo "Não foi possível actualizar. Verifica se a matrícula DEMO2026001 existe.";
}

?>
