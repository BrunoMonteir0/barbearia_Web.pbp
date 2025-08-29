<?php
session_start();

// Verifica se o usuário está logado (opcional, mas recomendado)
if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cadastro de Serviços - Barbearia Web</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet" />
  <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-900 text-white flex items-center justify-center min-h-screen">

  <div class="bg-gray-800 p-8 rounded-xl shadow-lg w-full max-w-lg">
    <h1 class="text-3xl font-bold mb-6 text-center">Cadastrar Novo Serviço</h1>

    <?php
    if (isset($_SESSION['erro_servico'])) {
      echo '<p class="bg-red-600 p-3 rounded mb-4">' . htmlspecialchars($_SESSION['erro_servico']) . '</p>';
      unset($_SESSION['erro_servico']);
    }
    if (isset($_SESSION['sucesso_servico'])) {
      echo '<p class="bg-green-600 p-3 rounded mb-4">' . htmlspecialchars($_SESSION['sucesso_servico']) . '</p>';
      unset($_SESSION['sucesso_servico']);
    }
    ?>

    <form action="processa_servico.php" method="POST" class="space-y-4">
      <input
        type="text"
        name="nome_servico"
        placeholder="Nome do serviço"
        required
        class="w-full p-3 rounded text-gray-900"
      />

      <textarea
        name="descricao_servico"
        placeholder="Descrição do serviço"
        rows="4"
        required
        class="w-full p-3 rounded text-gray-900 resize-none"
      ></textarea>

      <input
        type="number"
        step="0.01"
        min="0"
        name="preco_servico"
        placeholder="Preço (ex: 50.00)"
        required
        class="w-full p-3 rounded text-gray-900"
      />

      <button
        type="submit"
        class="w-full bg-amber-500 hover:bg-amber-600 text-black font-semibold py-3 rounded transition"
      >
        Cadastrar Serviço
      </button>
    </form>

    <p class="mt-6 text-center">
      <a href="indexLog.php" class="text-amber-400 hover:underline">Voltar para o início</a>
    </p>
  </div>

</body>
</html>
