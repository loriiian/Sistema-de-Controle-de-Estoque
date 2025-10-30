<?php
require_once 'src/templates/header.php'; 
?>

<script>document.title = 'Dashboard - Sistema de Estoque';</script>

<div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">Bem-vindo, <?php echo htmlspecialchars($nome_usuario); ?>!</h1>
        <p class="col-md-8 fs-4">
            Este é o painel principal do seu sistema de controle de estoque.
        </p>
        <p>Use o menu de navegação acima para gerenciar os produtos.</p>
        <a href="produtos_listar.php" class="btn btn-primary btn-lg" role="button">
            <i class="bi bi-box-seam"></i> Ver Produtos
        </a>
    </div>
</div>


<?php
require_once 'src/templates/footer.php'; 
?>