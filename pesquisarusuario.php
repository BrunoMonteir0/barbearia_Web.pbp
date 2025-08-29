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
        <a href="index.html" class="hover:text-amber-400">Início</a>
        <a href="login.html" class="hover:text-amber-400">Sair</a>
      </nav>
    </div>
  </header>

  <main class="container mx-auto py-12 px-4 flex-grow">
    <h2 class="text-3xl font-bold text-center mb-8">Lista de Usuários</h2>

    <!-- Formulário de Pesquisa -->
    <form method="GET" class="mb-6 flex flex-col md:flex-row items-center justify-center gap-4">
      <input type="text" name="pesquisa" value="<?= htmlspecialchars($pesquisa) ?>"
        placeholder="Pesquisar por nome ou email..."
        class="px-4 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-amber-400 w-full md:w-1/3" />
      <div class="flex gap-2">
        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-black px-4 py-2 rounded">Pesquisar</button>
        <a href="usuarios.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Listar Todos</a>
      </div>
    </form>

    
  </main>

  <footer class="bg-gray-800 text-center py-6 text-gray-400">
    &copy; 2025 Barbearia Web. Todos os direitos reservados.
  </footer>
</body>

</html>