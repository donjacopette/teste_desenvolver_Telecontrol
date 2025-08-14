<?php
include('conexao.php');
                                                                 //parte de cadastrar as ordem de serviço, trazendo as informaçoes do formulario
$nome = $_POST['nome'];                                                               //ja salvando o horario e dada da criação automatico 
$cpf = $_POST['cpf'];
$produto = $_POST['produto'];                  

function cadastraUsuario($conexao, $produto, $nome, $cpf) {
    $sql = "INSERT INTO ordem_servico (produto, nome_consumidor, cpf_consumidor) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conexao, $sql);
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "sss", $produto, $nome, $cpf);
    $resultado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $resultado;
}

if (cadastraUsuario($conexao, $produto, $nome, $cpf)) {
    // Redireciona para menu.php
    header("Location: menu.php");
    exit; 
} else {
    echo "Erro ao gravar os dados: " . mysqli_error($conexao);
}
?>
