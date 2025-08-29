<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

include('conexao.php');

$email = $_SESSION['email'];
$nome = '';
$telefone = '';

// Buscar dados do usuário no banco
$sql = "SELECT nome, telefone FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $nome = $row['nome'];
    $telefone = $row['telefone'];
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-900 text-white min-h-screen">

    <div class="container mx-auto py-12 max-w-xl">
        <h1 class="text-3xl font-bold mb-8 text-center">Editar Perfil</h1>

        <!-- Formulário de Edição -->
        <form action="atualizar_perfil.php" method="POST" class="space-y-4">
            <div>
                <label for="nome" class="block mb-1">Nome</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($nome); ?>"
                    class="w-full p-3 rounded text-black" required>
            </div>
            <div>
                <label for="telefone" class="block mb-1">Telefone</label>
                <input type="tel" id="telefone" name="telefone"  value="<?php echo htmlspecialchars($telefone); ?>"
                    class="w-full p-3 rounded text-black" required>
            </div>
            <div>
                <label for="email" class="block mb-1">E-mail</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"
                    class="w-full p-3 rounded text-black" readonly>
            </div>
            <div>
                <label for="senha" class="block mb-1">Nova Senha</label>
                <input type="text" id="senha" name="senha" class="w-full p-3 rounded text-black"
                    placeholder="Deixe em branco para manter a atual">
            </div>
            <button type="submit"
                class="bg-amber-500 text-black py-3 px-6 rounded font-semibold hover:bg-amber-600 transition w-full">
                Salvar Alterações
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="indexLog.php" class="text-amber-400 hover:underline">← Voltar para a Home</a>
        </div>
    </div>
</body>

</html>