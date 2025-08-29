<?php
session_start();
include('conexao.php');

// Inicializa variáveis
$pesquisa = $_GET['pesquisa'] ?? '';

// Consulta com filtro se houver pesquisa
if (!empty($pesquisa)) {
    $sql = "SELECT * FROM usuarios WHERE nome LIKE '%$pesquisa%' OR email LIKE '%$pesquisa%'";
} else {
    $sql = "SELECT * FROM usuarios";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pesquisar Usuários</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white min-h-screen flex flex-col">

    <header class="bg-gray-800 p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Usuários Cadastrados</h1>
            <nav class="space-x-6">
                <a href="admin.html" class="hover:text-amber-400">Painel</a>
                <a href="indexLog.php" class="hover:text-amber-400">Início</a>
                <a href="login.html" class="hover:text-amber-400">Sair</a>
            </nav>
        </div>
    </header>

    <main class="container mx-auto py-12 px-4 flex-grow">
        <h2 class="text-3xl font-bold text-center mb-8">Lista de Usuários</h2>

        <!-- Mensagem de sucesso -->
        <?php if (isset($_GET['msg'])): ?>
            <div class="bg-green-500 text-white text-center py-2 rounded mb-6">
                <?= htmlspecialchars($_GET['msg']) ?>
            </div>
        <?php endif; ?>

        <!-- Campo de pesquisa -->
        <form method="GET" action="usuarios.php" class="flex justify-center mb-6 gap-2">
            <input type="text" name="pesquisa" placeholder="Pesquisar por nome ou email"
                value="<?= htmlspecialchars($pesquisa) ?>" class="px-4 py-2 rounded text-black w-1/2" />
            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-black px-4 py-2 rounded">
                Pesquisar
            </button>
        </form>

        <!-- Tabela de usuários -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-gray-800 rounded-lg overflow-hidden">
                <thead class="bg-gray-700">
                    <tr>
                        <th class="text-left py-3 px-4">Nome</th>
                        <th class="text-left py-3 px-4">Telefone</th>
                        <th class="text-left py-3 px-4">Email</th>
                        <th class="text-left py-3 px-4">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($usuario = $result->fetch_assoc()): ?>
                            <tr class="border-t border-gray-700 hover:bg-gray-700">
                                <td class="py-2 px-4"><?= htmlspecialchars($usuario['nome']) ?></td>
                                <td class="py-2 px-4"><?= htmlspecialchars($usuario['telefone']) ?></td>
                                <td class="py-2 px-4"><?= htmlspecialchars($usuario['email']) ?></td>
                                <td class="py-2 px-4 space-x-2">
                                    <a href="editarusuario.php?id=<?= $usuario['cod_usuario'] ?>"
                                        class="bg-amber-500 text-black px-3 py-1 rounded hover:bg-amber-600">Editar</a>
                                    <a href="excluirusuario.php?id=<?= $usuario['cod_usuario'] ?>"
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"
                                        onclick="return confirm('Tem certeza que deseja excluir?');">Excluir</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-4">Nenhum usuário encontrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Botão Voltar -->
        <div class="flex justify-center mt-8">
            <a href="pesquisarusuario.php" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
                Voltar
            </a>
        </div>
    </main>

    <footer class="bg-gray-800 text-center py-6 text-gray-400">
        &copy; 2025 Barbearia Web. Todos os direitos reservados.
    </footer>
</body>

</html>