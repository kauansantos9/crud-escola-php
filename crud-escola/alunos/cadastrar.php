<?php include "../config/conexao.php"; ?>
<h2>Cadastrar Aluno</h2>

<form method="POST">
Nome:
<input type="text" name="nome">
<button type="submit">Salvar</button>
</form>

<?php
if(isset($_POST['nome'])){
$nome = $_POST['nome'];
mysqli_query($conn,"INSERT INTO alunos(nome) VALUES('$nome')");
header("Location:listar.php");
}
?>
