<?php 
    include '../conexao.php';

    $nome = $_GET['nome'];
    $preco = $_GET['preco'];
    $quantidade = $_GET['quantidade'];

    $insert = "INSERT INTO produto VALUES('','{$nome}','{$preco}', '{$quantidade}')";
    $result = $conn->query($insert);

    if($result === true){
        echo "<h1>Produto cadastrado com sucesso !</h1>";
    }else{
        echo "<h1>Erro ao adicionar !</h1>";
    }

?>

<a href="../index.php?pagina=listar">voltar</a>