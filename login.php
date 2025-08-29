<?php
session_start();
include('conexao.php');

// Pega os dados do formulário
$email = $_POST['email'];
$senha = $_POST['senha'];

// Protege contra SQL Injection
$email = $conn->real_escape_string($email);
$senha = $conn->real_escape_string($senha);

// Verifica no banco
$sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Usuário encontrado
    $usuario = $result->fetch_assoc();

    // Armazena na sessão
    $_SESSION['email'] = $usuario['email'];
    $_SESSION['tipo'] = $usuario['tipo']; // Ex: admin, comum, etc.

    header("Location: indexLog.php");
    exit();
} else {
    // Usuário não encontrado - mostra popup
    echo "
    <script>
        alert('Usuário não encontrado!');
        window.location.href = 'login.html';
    </script>";
}

$conn->close();
?>
