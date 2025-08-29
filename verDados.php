<?php
session_start();
require_once 'conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['email'])) {
    header('Location: login.html');
    exit();
}

$email = $_SESSION['email'];

// Busca os dados do usuário no banco
$sql = "SELECT nome, email, telefone, senha FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $usuario = $result->fetch_assoc();
} else {
    $_SESSION['erro'] = "Usuário não encontrado.";
    header("Location: perfil.php");
    exit();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Ver Informações - Barbearia Web</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white font-sans min-h-screen flex flex-col items-center p-6">
    <header class="w-full max-w-3xl mb-8">
        <h1 class="text-3xl font-bold mb-4">Informações do Usuário</h1>
        <a href="indexLog.php" class="text-amber-400 hover:underline">&larr; Voltar ao Perfil</a>
    </header>

    <main class="w-full max-w-3xl bg-gray-800 p-6 rounded-lg shadow-lg">
        <div class="mb-4">
            <strong>Nome:</strong> <span><?= htmlspecialchars($usuario['nome']) ?></span>
        </div>
        <div class="mb-4">
            <strong>E-mail:</strong> <span><?= htmlspecialchars($usuario['email']) ?></span>
        </div>
        <div class="mb-4">
            <strong>Telefone:</strong> <span><?= htmlspecialchars($usuario['telefone']) ?></span>
        </div>
        <div class="mb-4">
            <strong>Senha:</strong> <span><?= htmlspecialchars($usuario['senha']) ?></span>
            <!-- Exibe a senha em texto puro porque você pediu assim -->
        </div>
    </main>
</body>

</html>