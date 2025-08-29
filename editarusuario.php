<?php
session_start();
include('conexao.php');

// Verifica se o ID foi passado
if (!isset($_GET['id'])) {
    die("ID do usuário não informado.");
}

$id = intval($_GET['id']);
$erro = '';
$sucesso = '';

// Busca os dados do usuário
$sql = "SELECT * FROM usuarios WHERE cod_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario) {
    die("Usuário não encontrado.");
}

// Se o formulário for enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $email = $_POST['email'] ?? '';

    if (empty($nome) || empty($email)) {
        $erro = "Nome e e-mail são obrigatórios.";
    } else {
        $sql = "UPDATE usuarios SET nome = ?, telefone = ?, email = ? WHERE cod_usuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $nome, $telefone, $email, $id);

        if ($stmt->execute()) {
            header("Location: usuarios.php?msg=Usuário atualizado com sucesso");
            exit();
        } else {
            $erro = "Erro ao atualizar usuário: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white min-h-screen flex flex-col">

    <header class="bg-gray-800 p-4 shadow">
        <div class="container mx-auto">
            <h1 class="text-2xl font-bold">Editar Usuário</h1>
        </div>
    </header>

    <main class="container mx-auto py-12 px-4 flex-grow">
        <?php if ($erro): ?>
            <div class="bg-red-500 text-white p-4 rounded mb-6"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" class="max-w-xl mx-auto bg-gray-800 p-6 rounded shadow-md space-y-4">
            <div>
                <label for="nome" class="block mb-1 font-semibold">Nome</label>
                <input type="text" id="nome" name="nome" required value="<?= htmlspecialchars($usuario['nome']) ?>"
                    class="w-full px-4 py-2 rounded text-black">
            </div>
            <div>
                <label for="telefone" class="block mb-1 font-semibold">Telefone</label>
                <input type="text" id="telefone" name="telefone" value="<?= htmlspecialchars($usuario['telefone']) ?>"
                    class="w-full px-4 py-2 rounded text-black">
            </div>
            <div>
                <label for="email" class="block mb-1 font-semibold">Email</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($usuario['email']) ?>"
                    class="w-full px-4 py-2 rounded text-black">
            </div>
            <div class="flex justify-between mt-6">
                <a href="usuarios.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Cancelar</a>
                <button type="submit"
                    class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded">Salvar</button>
            </div>
        </form>
    </main>

    <footer class="bg-gray-800 text-center py-6 text-gray-400">
        &copy; 2025 Barbearia Web. Todos os direitos reservados.
    </footer>

</body>

</html>