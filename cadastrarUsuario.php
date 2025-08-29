<?php
include('conexao.php');

$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$senha2 = $_POST['senha2'];


if ($senha === $senha2) {
    $sql = "INSERT INTO usuarios (nome, telefone, email, senha)
            VALUES ('$nome','$telefone', '$email', '$senha')";

    if (mysqli_query($conn, $sql)) {
    //    echo "Usuário cadastrado com sucesso!";
        $conn->close();
        header("Refresh:0; url=login.html");
    } else {
        echo "Erro ao cadastrar: " . mysqli_error($conn);
        $conn->close();
    }
} else {
    echo "Senhas não coincidem! Tente novamente.";
    header("Refresh:3; url=cadastroUsuario.html");
    $conn->close();
}
?>