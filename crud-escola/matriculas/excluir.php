<?php include "../config/conexao.php";
$a=$_GET['a'];
$c=$_GET['c'];
mysqli_query($conn,"DELETE FROM matriculas
WHERE id_aluno=$a AND id_curso=$c");
header("Location:listar.php");
?>