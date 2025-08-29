<?php
session_start();
require_once 'conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['email'])) {
    header('Location: login.html');
    exit();
}

// Pega os dados do formulário
$novo_nome = $_POST['nome'] ?? '';
$novo_email = $_POST['email'] ?? '';
$novo_telefone = $_POST['telefone'] ?? '';
$nova_senha = $_POST['senha'] ?? '';

// E-mail atual do usuário na sessão
$email_atual = $_SESSION['email'];

if (!empty($nova_senha)) {
    // Salva a senha diretamente (sem hash)
    $sql = "UPDATE usuarios SET nome = ?, email = ?, telefone = ?, senha = ? WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $novo_nome, $novo_email, $novo_telefone, $nova_senha, $email_atual);
} else {
    // Caso o usuário não queira mudar a senha
    $sql = "UPDATE usuarios SET nome = ?, email = ?, telefone = ? WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $novo_nome, $novo_email, $novo_telefone, $email_atual);
}

if ($stmt->execute()) {
    // Atualiza o e-mail na sessão, se ele foi alterado
    $_SESSION['email'] = $novo_email;

    $_SESSION['sucesso'] = "Dados atualizados com sucesso!";
    header("Location: perfil.php");
    exit();
} else {
    $_SESSION['erro'] = "Erro ao atualizar: " . $stmt->error;
    header("Location: editar_perfil.php");
    exit();
}

$stmt->close();
$conn->close();
?>
