<?php include "../config/conexao.php";
$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM alunos WHERE id=$id");
header("Location:listar.php");
?>