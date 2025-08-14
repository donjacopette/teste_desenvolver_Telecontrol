<?php
    include('conexao.php');
?>

<?php
    include('conexao.php');

    $codigo = $_POST['codigo'];
    $descricao = $_POST['descricao'];                        //aqui e a parte que cadastra os produtos no banco de dados, trazendo as informaçoes do formulario
    $status = $_POST['status'];    



    function cadastraUsuario($conexao, $codigo, $descricao, $status){
        $inserir = "insert into produtos (codigo_produto, descricao, status) values ('{$codigo}', '{$descricao}','{$status}')";

        $resultadoDaInsercao = mysqli_query($conexao, $inserir);
        return $resultadoDaInsercao;
    }

    if(cadastraUsuario($conexao, $codigo, $descricao, $status)){
        echo "Dados inseridos com sucesso";
        header("Location: produtos.php");
    }else{
        $msg = mysqli_error($conexao);
        echo "Erro ao gravar os dados".$msg;
    }

?>