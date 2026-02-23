<?php include "../config/conexao.php";
$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM cursos WHERE id=$id");
header("Location:listar.php");
?>