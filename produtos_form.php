<?php
require_once 'src/templates/header.php';
require_once 'config/database.php';

$produto_id = null;
$nome = '';
$codigo = '';
$descricao = '';
$quantidade = '';
$preco = '';
$titulo_pagina = "Adicionar Novo Produto";
$action_url = "src/actions/produto_create.php";

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $produto_id = (int)$_GET['id'];

    try {
        $sql = "SELECT * FROM produtos WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$produto_id]);
        $produto = $stmt->fetch();

        if ($produto) {
            $nome = $produto['nome'];
            $codigo = $produto['codigo'];
            $descricao = $produto['descricao'];
            $quantidade = $produto['quantidade_estoque'];
            $preco = $produto['preco_venda'];

            $titulo_pagina = "Editar Produto";
            $action_url = "src/actions/produto_update.php";
        } else {
            $_SESSION['erro_msg'] = "Produto não encontrado.";
            header("Location: produtos_listar.php");
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['erro_msg'] = "Erro ao buscar produto: " . $e->getMessage();
        header("Location: produtos_listar.php");
        exit;
    }
}
?>

<script>document.title = '<?php echo $titulo_pagina; ?> - Sistema de Estoque';</script>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0"><?php echo $titulo_pagina; ?></h4>
                </div>
                <div class="card-body">

                    <form action="<?php echo $action_url; ?>" method="POST">
                        
                        <?php if ($produto_id): ?>
                            <input type="hidden" name="id" value="<?php echo $produto_id; ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome do Produto</label>
                            <input type="text" class="form-control" id="nome" name="nome" 
                                   value="<?php echo htmlspecialchars($nome); ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="codigo" class="form-label">Código (SKU)</label>
                                <input type="text" class="form-control" id="codigo" name="codigo" 
                                       value="<?php echo htmlspecialchars($codigo); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="quantidade" class="form-label">Quantidade em Estoque</label>
                                <input type="number" class="form-control" id="quantidade" name="quantidade" 
                                       value="<?php echo htmlspecialchars($quantidade); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="preco" class="form-label">Preço de Venda (R$)</label>
                            <input type="text" class="form-control" id="preco" name="preco" 
                                   placeholder="Ex: 19.99"
                                   value="<?php echo htmlspecialchars($preco); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição (Opcional)</label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="3"><?php echo htmlspecialchars($descricao); ?></textarea>
                        </div>

                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <a href="produtos_listar.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Voltar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Salvar Produto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
require_once 'src/templates/footer.php'; 
?>