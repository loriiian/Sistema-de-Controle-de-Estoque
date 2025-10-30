<?php
require_once 'src/templates/header.php';

require_once 'config/database.php';

try {
    $sql = "SELECT * FROM produtos ORDER BY nome ASC";
    $stmt = $pdo->query($sql);

    $produtos = $stmt->fetchAll();

} catch (PDOException $e) {
    echo "Erro ao buscar produtos: " . $e->getMessage();
    exit;
}
?>

<script>document.title = 'Gerenciar Produtos - Sistema de Estoque';</script>

<div class="container my-4">
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Gerenciamento de Produtos</h2>
    <div>
        <a href="src/reports/gerar_relatorio_produtos.php" target="_blank" class="btn btn-secondary me-2">
            <i class="bi bi-printer"></i> Gerar Relatório (PDF)
        </a>
        <a href="produtos_form.php" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Adicionar Novo Produto
        </a>
    </div>
</div>
    </div>

    <?php
    if (isset($_SESSION['sucesso_msg'])) {
        echo '<div class="alert alert-success">' . $_SESSION['sucesso_msg'] . '</div>';
        unset($_SESSION['sucesso_msg']);
    }
    if (isset($_SESSION['erro_msg'])) {
        echo '<div class="alert alert-danger">' . $_SESSION['erro_msg'] . '</div>';
        unset($_SESSION['erro_msg']);
    }
    ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nome</th>
                            <th>Código</th>
                            <th>Estoque (Qtd)</th>
                            <th>Preço (R$)</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($stmt->rowCount() > 0): ?>
                            <?php foreach ($produtos as $produto): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($produto['codigo']); ?></td>
                                    <td><?php echo $produto['quantidade_estoque']; ?></td>
                                    <td><?php echo 'R$ ' . number_format($produto['preco_venda'], 2, ',', '.'); ?></td>
                                    <td class="text-end">
                                        <a href="produtos_form.php?id=<?php echo $produto['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-fill"></i> Editar
                                        </a>
                                        <a href="src/actions/produto_delete.php?id=<?php echo $produto['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Tem certeza que deseja excluir este produto?');">
                                            <i class="bi bi-trash-fill"></i> Excluir
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Nenhum produto cadastrado ainda.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'src/templates/footer.php'; 
?>