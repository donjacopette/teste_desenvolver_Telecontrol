<?php
include("conexao.php");

// Verifica se o cookie existe
if (!isset($_COOKIE['login_token'])) {
    header("Location: index.php");
    exit;
}

$token = $_COOKIE['login_token'];

// Verifica no banco se o token é válido
$stmt = $conexao->prepare("SELECT nome_cliente FROM clientes WHERE token_login = ?");
if (!$stmt) {
    die("Erro no prepare: " . $conexao->error);
}                                                                                             //valida o login por cookie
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
    <title>Produtos</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" crossorigin="anonymous" />
</head>
<body>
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
<!-- Conteúdo centralizado -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Lista de Produtos</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th>Id Produto</th>
                                <th>Código do Produto</th>
                                <th>Descrição</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include('bd_produtos_all.php');
                            $produtos = listaProdutos($conexao);
                            foreach($produtos as $produto) :
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($produto['id_produto']) ?></td>
                                <td><?= htmlspecialchars($produto['codigo_produto']) ?></td>
                                <td><?= htmlspecialchars($produto['descricao']) ?></td>
                                <td><?= htmlspecialchars($produto['status']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="mt-3 d-flex justify-content-between">
                        <a href="menu.php" class="btn btn-primary">Voltar</a>
                        <a href="cadastro_produto.php" class="btn btn-success">Cadastrar Produto</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" crossorigin="anonymous"></script>
</body>
</html>
