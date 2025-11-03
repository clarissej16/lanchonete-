<div class="container">
    <form action="produto/inserir.php" method="get">
        <fieldset>
            <h1>Fazer cadastro do produto</h1>

            <!-- Campo de nome  -->
            <input class="form-control mb-3" type="text" placeholder="Nome do produto" required name="nome" id="">

            <!-- Campo de nota -->
            <input class="form-control mb-3" type="number" placeholder="Insira o preço do produto" required name="preco" id="">

            <input class="form-control mb-3" type="number" placeholder="Insira a quantidade do produto" required name="quantidade" id="">
            
            <!-- Botão de enviar os dados -->
            <input class="form-control mb-3 btn btn-primary" type="submit" value="Realizar cadastro">
        </fieldset>
    </form>
</div>