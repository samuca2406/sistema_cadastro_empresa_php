<?php
include("conexao.php");


$id = $_POST['id'];
$funcionarios = $_POST['funcionarios'];
$departamentos = $_POST['departamentos'];
$projetos = $_POST['projetos'];
$clientes = $_POST['clientes'];
$funcionario_projeto = $_POST['funcionario_projeto'];


$sql = "UPDATE empresa SET
    funcionarios = '$funcionarios',
    departamentos = '$departamentos',
    projetos = '$projetos',
    clientes = '$clientes',
    funcionario_projeto = '$funcionario_projeto'
    WHERE id = $id";


if (mysqli_query($conexao, $sql)) {
    header("Location: dashboard.php");
} else {
    echo "Erro ao atualizar: " . mysqli_error($conexao);
}
?>
