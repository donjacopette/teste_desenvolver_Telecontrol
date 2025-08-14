<?php
    include('conexao.php');
?>

<?php
    include('conexao.php');

    $nome = $_POST['nome'];
    $senha = $_POST['senha'];
    $cpf = $_POST['cpf'];
    $endereco = $_POST['endereco'];    



    function cadastraUsuario($conexao, $nome, $senha, $cpf, $endereco){
        $inserir = "insert into clientes (nome_cliente, senha, cpf, endereco) values ('{$nome}', '{$senha}','{$cpf}','{$endereco}')";

        $resultadoDaInsercao = mysqli_query($conexao, $inserir);
        return $resultadoDaInsercao;
    }

    if(cadastraUsuario($conexao, $nome, $senha, $cpf, $endereco)){
        echo "Dados inseridos com sucesso";
        header("Location: index.php");
    }else{
        $msg = mysqli_error($conexao);
        echo "Erro ao gravar os dados".$msg;
    }

?>