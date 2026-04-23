<?php
include("conexao.php");
$funcionarios = $_POST['funcionarios'];
$departamentos = $_POST['departamentos'];
$projetos = $_POST['projetos'];
$clientes = $_POST['clientes'];
$funcionario_projeto = $_POST['funcionario_projeto'];
// $clientes = $_POST['clientes'];
// $funcionario_projeto = $_POST['funcionario_projeto'];
$sql = "INSERT INTO empresa(funcionarios, departamentos,projetos,clientes,funcionario_projeto )
VALUES ('$funcionarios', '$departamentos', '$projetos', '$clientes','$funcionario_projeto')";
if (mysqli_query($conexao, $sql))
{
    header("Location:dashboard.php");
} else {  
    echo "Erro ao cadastrar: " . mysqli_error($conexao);
}
mysqli_close($conexao);
?>
