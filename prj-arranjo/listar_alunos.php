<?php

require "banco-de-dados.php";
require "alunos.php";

$objBanco = new BancoDeDados("localhost", "root", "", "prj_arranjo", "alunos");

$conexao = $objBanco->criarConexao();

$objBanco->criarBanco($conexao);
$objBanco->abrirBanco($conexao);
$objBanco->definirCharset($conexao);
$objBanco->criarTabela($conexao);

$objAluno = new Alunos();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lista de Alunos</title>
  <link rel="stylesheet" href="css.css">
</head>

<body>

  <main class="container-lista">

    <section class="card-lista">

      <h1>Meus Alunos</h1>

      <div class="tabela-container">
        <?php
          $objAluno->tabularDados($conexao, $objBanco->nomeDaTabela);
        ?>
      </div>

      <div class="acoes-lista">
        <a href="painel_professor.php" class="btn-voltar">Voltar ao painel</a>
        <a href="cadastrar_aluno.php" class="btn-cadastrar">Cadastrar novo aluno</a>
      </div>

    </section>

  </main>

</body>
</html>