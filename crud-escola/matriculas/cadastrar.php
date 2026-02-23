<?php include "../config/conexao.php"; ?>
<h2>Nova Matricula</h2>

<form method="POST">

Aluno:
<select name="aluno">
<?php
$alunos=mysqli_query($conn,"SELECT * FROM alunos");
while($a=mysqli_fetch_assoc($alunos)){
echo "<option value=".$a['id'].">".$a['nome']."</option>";
}
?>
</select>

<br><br>

Curso:
<select name="curso">
<?php
$cursos=mysqli_query($conn,"SELECT * FROM cursos");
while($c=mysqli_fetch_assoc($cursos)){
echo "<option value=".$c['id'].">".$c['nome']."</option>";
}
?>
</select>

<br><br>

<button type="submit">Salvar</button>
</form>

<?php
if(isset($_POST['aluno'])){
$aluno=$_POST['aluno'];
$curso=$_POST['curso'];

mysqli_query($conn,"INSERT INTO matriculas(id_aluno,id_curso)
VALUES('$aluno','$curso')");

header("Location:listar.php");
}
?>
