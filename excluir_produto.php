<?php
// Dentro de excluir_produto.php
include "conexao.php";
$id = (int)$_GET['id'];
$conn->query("DELETE FROM produtos WHERE id = $id");
header("Location: estoque.php"); // Redireciona de volta para a lista atualizada
exit();
?>