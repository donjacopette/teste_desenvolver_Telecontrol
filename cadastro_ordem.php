<?php
include("conexao.php");

// Verifica se o cookie existe
if (!isset($_COOKIE['login_token'])) {
    header("Location: index.php");
    exit;
}

$token = $_COOKIE['login_token'];                                                             //validação do login pelo cookie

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

// Lista produtos
$query = "SELECT codigo_produto, descricao FROM produtos";
$result = mysqli_query($conexao, $query);

$optionsProdutos = '';
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $codigo = htmlspecialchars($row['codigo_produto']);
        $descricao = htmlspecialchars($row['descricao']);
        $optionsProdutos .= "<option value='{$codigo}'>{$descricao} - Código: {$codigo}</option>";
    }
} else {
    $optionsProdutos = "<option disabled>Erro ao carregar produtos</option>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cadastrar Ordem</title>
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

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white text-center">
                    <h5 class="mb-0">Cadastrar Ordem de Serviço</h5>
                </div>
                <div class="card-body">
                    <form action="bd_ordem.php" method="post">
                        <div class="form-group">
                            <label for="nome">Nome do Consumidor</label>
                            <input type="text" class="form-control" name="nome" id="nome" placeholder="Digite o nome do consumidor" required>
                        </div>
                        <div class="form-group">
                            <label for="cpf">CPF do Consumidor</label>
                            <input type="text" class="form-control" name="cpf" id="cpf" placeholder="Digite o CPF" required>
                        </div>
                        <div class="form-group">
                            <label for="produto">Produto</label>
                            <select name="produto" id="produto" class="form-control" required>
                                <option value="" disabled selected>Selecione o produto</option>
                                <?= $optionsProdutos ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success btn-block">Cadastrar</button>
                        <a href="menu.php" class="btn btn-secondary btn-block">Voltar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" crossorigin="anonymous"></script>
</body>
</html>
