<?php
include('conexao.php');


function listaProdutos($conexao) {    
    $produtos = array();
    $resultado = mysqli_query($conexao, "select * from ordem_servico");
    
    while($produto = mysqli_fetch_assoc($resultado)) {
        array_push($produtos, $produto);
    }
    
    return $produtos;
    

}
