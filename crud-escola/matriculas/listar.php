<?php include "../config/conexao.php"; ?>
<h2>Matriculas</h2>
<a href="cadastrar.php">Nova Matricula</a><br><br>

<?php
$sql = mysqli_query($conn,"
SELECT alunos.nome as aluno,
cursos.nome as curso,
matriculas.id_aluno,
matriculas.id_curso
FROM matriculas
JOIN alunos ON alunos.id=matriculas.id_aluno
JOIN cursos ON cursos.id=matriculas.id_curso
");

while($row=mysqli_fetch_assoc($sql)){
echo $row['aluno']." - ".$row['curso'];
echo " <a href='excluir.php?a=".$row['id_aluno']."&c=".$row['id_curso']."'>Excluir</a>";
echo "<br>";
}
?>
<br>
<a href="../index.php">Voltar</a>
