<?php include "../config/conexao.php"; ?>
<h2>Cadastrar Curso</h2>

<form method="POST">
Curso:
<input type="text" name="nome">
<button type="submit">Salvar</button>
</form>

<?php
if(isset($_POST['nome'])){
$nome = $_POST['nome'];
mysqli_query($conn,"INSERT INTO cursos(nome) VALUES('$nome')");
header("Location:listar.php");
}
?>
