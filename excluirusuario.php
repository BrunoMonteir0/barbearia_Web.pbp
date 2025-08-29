<?php
session_start();
include('conexao.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM usuarios WHERE cod_usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: usuarios.php?msg=Usuário excluído com sucesso");
        exit();
    } else {
        echo "Erro ao excluir usuário: " . $conn->error;
    }
} else {
    echo "ID do usuário não especificado.";
}
?>
