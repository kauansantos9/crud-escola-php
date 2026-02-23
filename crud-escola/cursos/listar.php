<?php include "../config/conexao.php"; ?>
<h2>Cursos</h2>
<a href="cadastrar.php">Novo Curso</a><br><br>

<?php
$sql = mysqli_query($conn,"SELECT * FROM cursos");
while($row = mysqli_fetch_assoc($sql)){
echo $row['nome'];
echo " <a href='excluir.php?id=".$row['id']."'>Excluir</a>";
echo "<br>";
}
?>
<br>
<a href="../index.php">Voltar</a>
