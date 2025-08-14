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
    <title>Document</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" crossorigin="anonymous" />
</head>
<body>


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



<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-sm-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title text-center mb-4">Cadastrar Produto</h4>
                    <form action="bd_cadastro_produto.php" method="post">
                        <div class="form-group">
                            <label for="codigo">Código do Produto:</label>
                            <input type="text" class="form-control" name="codigo" id="codigo" placeholder="Digite o código do produto" required>
                        </div>
                        <div class="form-group">
                            <label for="descricao">Descrição do Produto:</label>
                            <input type="text" class="form-control" name="descricao" id="descricao" placeholder="Digite a descrição do produto" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status do Produto:</label>
                            <input type="text" class="form-control" name="status" id="status" placeholder="Status do produto" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-block">Cadastrar</button>
                        <a href="produtos.php" class="btn btn-danger btn-block mt-2">Voltar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

    
</body>
</html>