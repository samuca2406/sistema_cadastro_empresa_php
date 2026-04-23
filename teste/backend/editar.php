<?php
include("conexao.php");


$id = $_GET['id'];
$sql = "SELECT * FROM cadastro WHERE id = $id";
$result = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_assoc($result);
?>


<h2>Editar Usuário</h2>
<form action="atualizar.php" method="POST">



  <input type="hidden" name="id" value="<?php echo $dados['id']; ?>">
  funcionários: <input type="text" name="funcionarios" value="<?php echo $dados['funcionarios']; ?>"><br>
  departamentos: <input type="text" name="departamentos" value="<?php echo $dados['departamentos']; ?>"><br>
  projetos: <input type="text" name="projetos" value="<?php echo $dados['projetos']; ?>"><br>
  clientes: <input type="text" name="clientes" value="<?php echo $dados['clientes']; ?>"><br>
  funcionário-Projeto: <input type="text" name="funcionario_projeto" value="<?php echo $dados['funcionario_projeto']; ?>"><br>


  <button type="submit">Atualizar</button>
</form>
