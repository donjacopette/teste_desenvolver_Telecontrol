<?php

    $st = 0;
    @$st = $_REQUEST['st'];
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Sistema</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" crossorigin="anonymous" />
        <!-- Abaixo um css para estilizar a tela de login -->
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border-radius: 1rem;                                                    
            box-shadow: 0 4px 25px rgba(0,0,0,0.3);
            padding: 2rem;
            width: 100%;
            max-width: 420px;
            background-color: #fff;
        }
        .btn-primary {
            background: #667eea;
            border: none;
        }
        .btn-primary:hover {
            background: #5a67d8;
        }
        .modal-header {
            background: #667eea;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="card shadow-lg">
    <h3 class="text-center mb-4">Entrar no Sistema</h3>
    <form action="bd_logar.php" method="post" autocomplete="off">
        <div class="form-group">
            <label for="nome">Usuário</label>
            <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite seu usuário" required>
        </div>
        <div class="form-group">
            <label for="senha">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha" placeholder="Digite sua senha" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block mb-3">Entrar</button>
    </form>
    <div class="text-center">
        <button class="btn btn-outline-primary" data-toggle="modal" data-target="#modalCadastro">Cadastrar-se</button>
    </div>
</div>

<!-- Modal Cadastro -->
<div class="modal fade" id="modalCadastro" tabindex="-1" role="dialog" aria-labelledby="modalCadastroLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCadastroLabel">Cadastro de Usuário</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="bd_cadastro_usuario.php" method="post" autocomplete="off" id="formCadastro">
          <div class="form-group">
            <label for="nomeCadastro">Nome</label>
            <input type="text" class="form-control" id="nomeCadastro" name="nome" placeholder="Seu nome" required>
          </div>
          <div class="form-group">
            <label for="emailCadastro">CPF</label>
            <input type="text" class="form-control" id="cpfcadastro" name="cpf" placeholder="Seu CPF" required>
          </div>
          <div class="form-group">
            <label for="senhaCadastro">Senha</label>
            <input type="password" class="form-control" id="senhaCadastro" name="senha" placeholder="Senha" required>
          </div>
           <div class="form-group">
            <label for="senhaCadastro">Endereço:</label>
            <input type="text" class="form-control" id="enderecocadastro" name="endereco" placeholder="Endereço" required>
          </div>             
          <button type="submit" class="btn btn-success btn-block">Cadastrar</button>
        </form>
      </div>
    </div>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" crossorigin="anonymous"></script>

</body>
</html>
