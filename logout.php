<?php
include("conexao.php");

if (isset($_COOKIE['login_token'])) {
    $token = $_COOKIE['login_token'];                         //aqui mata o cookie voltando para parte de login

    // Remove token do banco
    $stmt = $conexao->prepare("UPDATE clientes SET token_login = NULL WHERE token_login = ?");
    if ($stmt) {
        $stmt->bind_param("s", $token);
        $stmt->execute();
    }

    // Apaga cookie
    setcookie("login_token", "", time() - 3600, "/");
}

header("Location: index.php");
exit;
?>
