<?php 

    include "conexao.php";

    if(isset($_GET['id'])){

        $id = $_GET['id'];

        $select = "SELECT * FROM produto WHERE id = $id";

        $result = $conn->query($select);

        $produto = $result->fetch_object();
    }

?>
<div class="container">
    <form action="produto/atualizar.php" method="get">
        <fieldset>
            <h1>Atualizar Produto</h1>

            <!-- Campo invisível do id -->

            <input type="hidden" name="id" value="<?= $produto->id ?>">

            <!-- Campo de nome  -->
            <input class="form-control mb-3" type="text" required 
            placeholder="Nome do produto"  
            value="<?= $produto->nome ?>"
            name="nome" id="">

            <!-- Campo de nota -->
            <input class="form-control mb-3" type="number" required
            placeholder="Insira a quantidade do produto"  
            value="<?= $produto->preco ?>" 
            name="preco" id="">

            <input class="form-control mb-3" type="number" required
            placeholder="Insira o peço do produto"  
            value="<?= $produto->quantidade ?>" 
            name="quantidade" id="">
            
            <!-- Botão de enviar os dados -->
            <input class="form-control mb-3 btn btn-primary" type="submit" 
            value="Atualizar">
        </fieldset>
    </form>
</div>