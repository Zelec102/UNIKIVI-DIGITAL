<?php
session_start();

// Terminar apenas a sessão do estudante
unset($_SESSION["estudante_id"]);
unset($_SESSION["nome_estudante"]);
unset($_SESSION["matricula"]);

// Manter intacta a sessão dos funcionários
header("Location: index.php?modo=login");
exit();
?>