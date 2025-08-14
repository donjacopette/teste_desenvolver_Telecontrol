<?php
include("conexao.php");

if (!isset($_COOKIE['login_token'])) {
    header("Location: index.php");
    exit;                                                          //valida o login por cookie
}

$token = $_COOKIE['login_token'];

$stmt = $conexao->prepare("SELECT nome_cliente FROM clientes WHERE token_login = ?");
if (!$stmt) {
    die("Erro no prepare: " . $conexao->error);
}
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header("Location: index.php");
    exit;
}

$nomeUsuario = htmlspecialchars($user['nome_cliente']);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Menu - Ordens de Serviço</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" crossorigin="anonymous" />
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand font-weight-bold" href="#">Sistema OS</a>
        <div class="ml-auto d-flex align-items-center">
            <span class="navbar-text text-white mr-3">
                👋 Bem-vindo, <?= $nomeUsuario ?>
            </span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
        </div>
    </div>
</nav>

<!-- Conteúdo -->
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">📋 Lista de Ordens de Serviço</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nº Ordem</th>
                            <th>Nome Consumidor</th>
                            <th>CPF Consumidor</th>
                            <th>Produto</th>
                            <th>Data Abertura</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            include('banco-all.php');
                            $produtos = listaProdutos($conexao);
                            foreach($produtos as $produto) :
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($produto['numero_ordem']) ?></td>
                            <td><?= htmlspecialchars($produto['nome_consumidor']) ?></td>
                            <td><?= htmlspecialchars($produto['cpf_consumidor']) ?></td>
                            <td><?= htmlspecialchars($produto['produto']) ?></td>
                            <td><?= htmlspecialchars($produto['data_abertura']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer text-right">
            <a href="cadastro_ordem.php" class="btn btn-success mr-2">
                ➕ Nova Ordem de Serviço
            </a>
            <a href="produtos.php" class="btn btn-info">
                📦 Produtos
            </a>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" crossorigin="anonymous"></script>

</body>
</html>
