<?php
// Incluindo a conexão
include("conexao.php");


// fazendo a busca no banco
$sql = "SELECT * FROM empresa";
//Variável result responsável por trazer os dados do banco para
// Interface do usuário
$result = mysqli_query($conexao, $sql);
?>




<style>
   
.container {
    width: 80%;
    margin: 0 auto;
    padding: 20px;
}








.table-container {
    margin-top: 20px;
}




table {
    width: 100%;
    border-collapse: collapse;
}




th, td {
    padding: 12px;
    text-align: left;
    border: 1px solid #ddd;
}




th {
    background-color: #f4f4f4;
}
.panel {
    margin-top: 30px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}


h1 {
    color: #333;
}


#user {
    font-size: 18px;
    margin-top: 10px;
}
.btn-dashboard {
    margin-top: 20px;
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}
.btn-dashboard:hover {
    background-color: #0056b3;
}


.container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: space-between;
}
.table-container, .panel {
    flex: 1 1 48%;
}
@media (max-width: 768px) {
    .container {
        flex-direction: column;
        align-items: center;
    }
    .table-container, .panel {
        flex: 1 1 100%;
    }
}
</style>
<div class="container">
    <h2>Lista de Usuários</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>departamento</th>
        <th>projetos</th>
        <th>clientes</th>
        <th>funcionario_projeto</th>
       
      </tr>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
  <tr>
    <td><?php echo $row['id_empresa']; ?></td>
    <td><?php echo $row['funcionarios']; ?></td>
    <td><?php echo $row['departamentos']; ?></td>
    <td><?php echo $row['clientes']; ?></td>
    <td><?php echo $row['funcionario_projeto']; ?></td>
   </tr>
<?php } ?>
    </table>
  </div>
Painel
<h1>Bem-vindo(a)!</h1>
  <p id="user">Vamos trabalhar, pois ninguém nasceu rico!.</p>
  <button class="btn-dashboard" onclick="Dashboard()">Ir para o Dashboard</button>
  <script>
     function Dashboard() {
     window.location.href = "dashboard.php";


    }
  </script>




