<?php
session_start();


if (!isset($_SESSION['email'])) {
  header("Location: login.html");
  exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Barbearia Web</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-gray-900 text-white">
  <!-- Header -->
  <header class="bg-gray-800 p-4 shadow-lg">
    <div class="container mx-auto flex justify-between items-center">
      <h1 class="text-2xl font-bold">Barbearia Web</h1>
      <nav class="space-x-6 flex items-center">
        <a href="#servicos" class="hover:text-amber-400">Serviços</a>
        <a href="#agendamento" class="hover:text-amber-400">Agendamento</a>
        <a href="#profissionais" class="hover:text-amber-400">Profissionais</a>
        <a href="#contato" class="hover:text-amber-400">Contato</a>

        <!-- Menu do Usuário -->
        <div class="relative ml-6 flex items-center space-x-4">
          <?php if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'admin'): ?>
            <a href="cadastro_servicos.php" class="bg-amber-500 text-black px-4 py-2 rounded hover:bg-amber-600 transition">Cadastrar</a>
            <a href="admin.html" class="bg-amber-500 text-black px-4 py-2 rounded hover:bg-amber-600 transition">admin</a>
          <?php endif; ?>
          <div class="relative">
            <button onclick="toggleMenu()" class="bg-gray-700 px-4 py-2 rounded hover:bg-gray-600 transition">
              <?php echo htmlspecialchars($_SESSION['email']); ?>
            </button>
            <div id="menuUsuario" class="hidden absolute right-0 mt-2 w-48 bg-white text-black rounded shadow-lg z-50">
              <a href="perfil.php" class="block px-4 py-2 hover:bg-gray-100">Editar Perfil</a>
              <a href="verDados.php" class="block px-4 py-2 hover:bg-gray-100">Ver Informações</a>
              <a href="logout.php" class="block px-4 py-2 hover:bg-red-100 text-red-600">Sair</a>
            </div>
          </div>
        </div>
      </nav>
    </div>
  </header>

  <script>
    function toggleMenu() {
      const menu = document.getElementById("menuUsuario");
      menu.classList.toggle("hidden");
    }

    window.addEventListener('click', function(e) {
      const menu = document.getElementById("menuUsuario");
      const button = e.target.closest("button");
      if (!e.target.closest('#menuUsuario') && !button) {
        menu.classList.add('hidden');
      }
    });
  </script>

  <!-- Hero -->
  <section class="text-center py-20 bg-gray-900">
    <h2 class="text-4xl font-bold mb-4">Seu novo jeito de agendar cortes</h2>
    <p class="text-gray-400 mb-8">Automatize agendamentos, controle horários e ofereça uma experiência premium aos seus clientes.</p>
    <a href="#agendamento" class="bg-amber-500 text-black px-6 py-2 rounded-full font-semibold hover:bg-amber-600 transition">Agendar Agora</a>
  </section>

  <!-- Serviços -->
  <section id="servicos" class="py-16 bg-gray-800">
    <div class="container mx-auto">
      <h3 class="text-3xl font-bold text-center mb-12">Nossos Serviços</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-gray-700 p-6 rounded-xl shadow hover:shadow-xl transition">
          <h4 class="text-xl font-bold mb-2">Corte Masculino</h4>
          <p class="text-gray-300">Corte moderno, clássico ou degradê. Estilo e personalidade garantidos.</p>
        </div>
        <div class="bg-gray-700 p-6 rounded-xl shadow hover:shadow-xl transition">
          <h4 class="text-xl font-bold mb-2">Barba Completa</h4>
          <p class="text-gray-300">Barba desenhada com navalha quente e produtos especiais.</p>
        </div>
        <div class="bg-gray-700 p-6 rounded-xl shadow hover:shadow-xl transition">
          <h4 class="text-xl font-bold mb-2">Sobrancelha</h4>
          <p class="text-gray-300">Design masculino com pinça e finalização.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Agendamento -->
  <section id="agendamento" class="py-16 bg-gray-900">
    <div class="container mx-auto text-center">
      <h3 class="text-3xl font-bold mb-8">Agende seu horário</h3>
      <form action="agendar.php" method="POST" class="max-w-xl mx-auto grid grid-cols-1 gap-4 text-black bg-white p-6 rounded-xl shadow">
        <input type="text" name="nome" placeholder="Seu nome" class="p-3 rounded" required />
        <input type="tel" name="telefone" placeholder="Telefone" class="p-3 rounded" required />
        <select name="servico" class="p-3 rounded" required>
          <option selected disabled>Escolha o serviço</option>
          <option value="Corte Masculino">Corte Masculino</option>
          <option value="Barba Completa">Barba Completa</option>
          <option value="Sobrancelha">Sobrancelha</option>
        </select>
        <input type="datetime-local" name="data_hora" class="p-3 rounded" required />
        <button type="submit" class="bg-amber-500 text-black py-3 px-6 rounded font-semibold hover:bg-amber-600 transition">Confirmar Agendamento</button>
      </form>
    </div>
  </section>

  <!-- Profissionais -->
  <section id="profissionais" class="py-16 bg-gray-800">
    <div class="container mx-auto text-center">
      <h3 class="text-3xl font-bold mb-12">Nossa Equipe</h3>
      <div class="flex flex-wrap justify-center gap-8">
        <div class="w-64 bg-gray-700 p-6 rounded-xl shadow text-white">
          <h4 class="font-bold text-xl mb-2">João Silva</h4>
          <p>Especialista em cortes modernos e barba completa.</p>
        </div>
        <div class="w-64 bg-gray-700 p-6 rounded-xl shadow text-white">
          <h4 class="font-bold text-xl mb-2">Carlos Mendes</h4>
          <p>Experiência em cortes clássicos e sobrancelhas.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Contato -->
  <section id="contato" class="py-16 bg-gray-900">
    <div class="container mx-auto text-center">
      <h3 class="text-3xl font-bold mb-4">Entre em Contato</h3>
      <p class="mb-6 text-gray-400">Estamos disponíveis no WhatsApp para agendamentos e dúvidas.</p>
      <a href="https://wa.me/5500000000000" target="_blank" class="bg-emerald-500 text-black px-6 py-3 rounded-full font-semibold hover:bg-emerald-600 transition">Fale Conosco</a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-800 text-center py-6 text-gray-400">
    &copy; 2025 Barbearia Web. Todos os direitos reservados.
  </footer>
</body>
</html>
