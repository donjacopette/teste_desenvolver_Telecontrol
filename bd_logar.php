<?php
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = isset($_POST["nome"]) ? $_POST["nome"] : '';
    $senha   = isset($_POST["senha"]) ? $_POST["senha"] : '';

   
    $stmt = $conexao->prepare("SELECT id_cliente FROM clientes WHERE nome_cliente = ? AND senha = ?");
    if (!$stmt) {
        die("Erro no prepare: " . $conexao->error);
    }

    $stmt->bind_param("ss", $usuario, $senha);    //essa parte e onde cria o cookie para validar login nas demias paginas
    $stmt->execute();
    $resultado = $stmt->get_result();
    $user = $resultado->fetch_assoc();

    if ($user) {
        // Gera token seguro
        $token = bin2hex(openssl_random_pseudo_bytes(32));

        // Salva token no banco
        $stmt = $conexao->prepare("UPDATE clientes SET token_login = ? WHERE id_cliente = ?");
        if (!$stmt) {
            die("Erro no prepare (update): " . $conexao->error);
        }
        $stmt->bind_param("si", $token, $user['id_cliente']);
        $stmt->execute();

        // Cria cookie válido por 30 dias
        setcookie("login_token", $token, time() + (86400 * 30), "/", "", false, true);

        header("Location: menu.php");
        exit;
    } else {
        echo "<script>alert('Login e/ou senha inválido'); window.location.href='login.php';</script>";
    }
}
?>
