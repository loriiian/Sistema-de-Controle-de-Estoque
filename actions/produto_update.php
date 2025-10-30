<?php
session_start();

require_once '../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int)$_POST['id'];
    $nome = trim($_POST['nome']);
    $codigo = trim($_POST['codigo']);
    $descricao = trim($_POST['descricao']);
    $quantidade = (int)$_POST['quantidade'];
    $preco = (float)str_replace(',', '.', $_POST['preco']);

    if ($id <= 0) {
        $_SESSION['erro_msg'] = "ID do produto inválido!";
        header("Location: ../../produtos_listar.php");
        exit;
    }

    if (empty($nome) || empty($codigo) || $quantidade < 0 || $preco < 0) {
        $_SESSION['erro_msg'] = "Dados inválidos! Verifique os campos obrigatórios.";
        header("Location: ../../produtos_form.php?id=" . $id);
        exit;
    }

    try {
        $sql_check = "SELECT id FROM produtos WHERE codigo = ? AND id != ?";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$codigo, $id]);

        if ($stmt_check->fetch()) {
            $_SESSION['erro_msg'] = "O código '$codigo' já está sendo usado por outro produto.";
            header("Location: ../../produtos_form.php?id=" . $id);
            exit;
        }

        $sql_update = "UPDATE produtos SET 
                           nome = ?, 
                           codigo = ?, 
                           descricao = ?, 
                           quantidade_estoque = ?, 
                           preco_venda = ? 
                       WHERE id = ?";
        
        $stmt_update = $pdo->prepare($sql_update);

        if ($stmt_update->execute([$nome, $codigo, $descricao, $quantidade, $preco, $id])) {
            
            $_SESSION['sucesso_msg'] = "Produto atualizado com sucesso!";
            header("Location: ../../produtos_listar.php");
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['erro_msg'] = "Erro ao atualizar produto: " . $e->getMessage();
        header("Location: ../../produtos_form.php?id=" . $id);
        exit;
    }

} else {
    $_SESSION['erro_msg'] = "Acesso inválido.";
    header("Location: ../../produtos_listar.php");
    exit;
}
?>