<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fundamentos de Banco de Dados com PHP</title>
  <link rel="stylesheet" href="css.css">
</head>

<body>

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

    $matriculaEditar = "";
    $nomeEditar = "";
    $emailEditar = "";
    $telefoneEditar = "";
    $dataNascimentoEditar = "";
    $nivelEditar = "";

    if(isset($_POST["editar"])) {

      $id = $_POST["id"];

      $dadosAluno = $objAluno->buscarAluno($conexao, $objBanco->nomeDaTabela, $id);

      $matriculaEditar = $dadosAluno["matricula"];
      $nomeEditar = $dadosAluno["nome"];
      $emailEditar = $dadosAluno["email"];
      $telefoneEditar = $dadosAluno["telefone"];
      $dataNascimentoEditar = $dadosAluno["data_nascimento"];
      $nivelEditar = $dadosAluno["nivel"];
    }

  ?>

  <h1>Cadastrar Aluno(a)</h1>

  <form action="cadastrar_aluno.php" method="post">

    <fieldset>

      <legend>Dados cadastrais do aluno(a)</legend>

      <input type="hidden" name="matricula" value="<?php echo $matriculaEditar; ?>">

      <label>Nome:</label><br>
      <input type="text" name="nome" value="<?php echo $nomeEditar; ?>" autofocus><br><br>

      <label>Email:</label><br>
      <input type="email" name="email" value="<?php echo $emailEditar; ?>"><br><br>

      <label>Telefone:</label><br>
      <input type="text" name="telefone" value="<?php echo $telefoneEditar; ?>"><br><br>

      <label>Data de nascimento:</label><br>
      <input type="date" name="data_nascimento" value="<?php echo $dataNascimentoEditar; ?>"><br><br>

      <label>Nível:</label><br>
      <select name="nivel">
        <option value="">Selecione</option>
        <option value="Iniciante" <?php if($nivelEditar == "Iniciante") echo "selected"; ?>>Iniciante</option>
        <option value="Intermediário" <?php if($nivelEditar == "Intermediário") echo "selected"; ?>>Intermediário</option>
        <option value="Avançado" <?php if($nivelEditar == "Avançado") echo "selected"; ?>>Avançado</option>
        <option value="Profissional" <?php if($nivelEditar == "Profissional") echo "selected"; ?>>Profissional</option>
      </select>

      <div>

        <?php if($matriculaEditar == "") { ?>
          <button type="submit" name="cadastrar">Cadastrar aluno</button>
        <?php } else { ?>
          <button type="submit" name="atualizar">Atualizar aluno</button>
        <?php } ?>

      </div>

    </fieldset>

      <div style="max-width:650px; margin:auto;">
    <a href="painel_professor.php" class="btn-voltar">Voltar ao painel</a>
  </div>

  </form>

  <?php

    if(isset($_POST["cadastrar"])) {

      $objAluno->receberDadosForm($conexao);

      if(
        empty($objAluno->nome) ||
        empty($objAluno->email) ||
        empty($objAluno->telefone) ||
        empty($objAluno->dataNascimento) ||
        empty($objAluno->nivel)
      ){
        echo "<p style='color:red;'>Caro usuário(a), preencha todos os campos!</p>";
      }
      else {
        $objAluno->cadastrar($conexao, $objBanco->nomeDaTabela);
        echo "<p>Dados cadastrados com sucesso.</p>";
      }
    }

    else if(isset($_POST["atualizar"])) {

      $id = $_POST["matricula"];

      $objAluno->receberDadosForm($conexao);

      if(
        empty($objAluno->nome) ||
        empty($objAluno->email) ||
        empty($objAluno->telefone) ||
        empty($objAluno->dataNascimento) ||
        empty($objAluno->nivel)
      ){
        echo "<p style='color:red;'>Caro usuário(a), preencha todos os campos!</p>";
      }
      else {
        $objAluno->editar($conexao, $objBanco->nomeDaTabela, $id);
        echo "<p>Dados do aluno atualizados com sucesso.</p>";
      }
    }

    else if(isset($_POST["excluir"])) {

      $id = $_POST["id"];

      $objAluno->excluir($conexao, $objBanco->nomeDaTabela, $id);

      echo "<p>Aluno excluído com sucesso.</p>";
    }

    $objAluno->tabularDados($conexao, $objBanco->nomeDaTabela);

    $objBanco->desconectar($conexao);

  ?>

</body>
</html>