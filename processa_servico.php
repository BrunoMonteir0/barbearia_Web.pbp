<?php
// processa_servico.php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

$nome = $_POST['nome_servico'] ?? '';
$descricao = $_POST['descricao_servico'] ?? '';
$preco = $_POST['preco_servico'] ?? '';

// Validação simples dos campos
if (empty($nome) || empty($descricao) || empty($preco)) {
    $_SESSION['erro_servico'] = "Por favor, preencha todos os campos.";
    header("Location: cadastro_servicos.php");
    exit();
}

// Converter preço para float (se vier como string)
$preco = floatval($preco);

// Preparar a query
$sql = "INSERT INTO serviços (nome, descricao, preco) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    // Preparação falhou, mostrar erro real do banco
    $_SESSION['erro_servico'] = "Erro na preparação da consulta: " . $conn->error;
    header("Location: cadastro_servicos.php");
    exit();
}

// Bind dos parâmetros
$stmt->bind_param("ssd", $nome, $descricao, $preco);

// Executar e verificar resultado
if ($stmt->execute()) {
    $_SESSION['sucesso_servico'] = "Serviço cadastrado com sucesso!";
    header("Location: cadastro_servicos.php");
} else {
    $_SESSION['erro_servico'] = "Erro ao cadastrar serviço: " . $stmt->error;
    header("Location: cadastro_servicos.php");
}

$stmt->close();
$conn->close();
exit();
?>
