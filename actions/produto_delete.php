<?php
session_start();

require_once '../../config/database.php';

if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['erro_msg'] = "Você precisa estar logado para excluir produtos.";
    header("Location: ../../login.php");
    exit;
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    $id = (int)$_GET['id'];

    try {

        $sql = "DELETE FROM produtos WHERE id = ?";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$id])) {

            if ($stmt->rowCount() > 0) {
                $_SESSION['sucesso_msg'] = "Produto excluído com sucesso!";
            } else {
                $_SESSION['erro_msg'] = "Produto não encontrado ou já excluído.";
            }
        }

        header("Location: ../../produtos_listar.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['erro_msg'] = "Erro ao excluir produto: " . $e->getMessage();
        header("Location: ../../produtos_listar.php");
        exit;
    }

} else {
    $_SESSION['erro_msg'] = "ID do produto não fornecido.";
    header("Location: ../../produtos_listar.php");
    exit;
}
?>