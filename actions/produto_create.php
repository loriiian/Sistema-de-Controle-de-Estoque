<?php
session_start();

require_once '../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST['nome']);
    $codigo = trim($_POST['codigo']);
    $descricao = trim($_POST['descricao']);
    $quantidade = (int)$_POST['quantidade'];
    $preco = (float)str_replace(',', '.', $_POST['preco']);
    if (empty($nome) || empty($codigo) || $quantidade < 0 || $preco < 0) {
        $_SESSION['erro_msg'] = "Dados inválidos! Verifique os campos obrigatórios.";
        header("Location: ../../produtos_form.php");
        exit;
    }

    try {
        $sql_check = "SELECT id FROM produtos WHERE codigo = ?";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$codigo]);

        if ($stmt_check->fetch()) {
            $_SESSION['erro_msg'] = "O código '$codigo' já está cadastrado.";
            header("Location: ../../produtos_form.php");
            exit;
        }

        $sql_insert = "INSERT INTO produtos (nome, codigo, descricao, quantidade_estoque, preco_venda) 
                       VALUES (?, ?, ?, ?, ?)";
        
        $stmt_insert = $pdo->prepare($sql_insert);

        if ($stmt_insert->execute([$nome, $codigo, $descricao, $quantidade, $preco])) {
            

            $_SESSION['sucesso_msg'] = "Produto cadastrado com sucesso!";
            header("Location: ../../produtos_listar.php");
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['erro_msg'] = "Erro ao cadastrar produto: " . $e->getMessage();
        header("Location: ../../produtos_form.php");
        exit;
    }

} else {
    $_SESSION['erro_msg'] = "Acesso inválido.";
    header("Location: ../../produtos_listar.php");
    exit;
}
?>