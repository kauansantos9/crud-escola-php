<?php include "../config/conexao.php"; ?>
<h2>Alunos</h2>
<a href="cadastrar.php">Novo Aluno</a><br><br>

<?php
$sql = mysqli_query($conn,"SELECT * FROM alunos");
while($row = mysqli_fetch_assoc($sql)){
echo $row['nome'];
echo " <a href='excluir.php?id=".$row['id']."'>Excluir</a>";
echo "<br>";
}
?>
<br>
<a href="../index.php">Voltar</a>
