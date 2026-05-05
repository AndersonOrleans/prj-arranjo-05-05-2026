<?php

class Alunos {

  public $matricula;
  public $nome;
  public $email;
  public $telefone;
  public $dataNascimento;
  public $nivel;

  function receberDadosForm($conexao) {
    $this->nome           = trim($conexao->escape_string($_POST["nome"]));
    $this->email          = trim($conexao->escape_string($_POST["email"]));
    $this->telefone       = trim($conexao->escape_string($_POST["telefone"]));
    $this->dataNascimento = trim($conexao->escape_string($_POST["data_nascimento"]));
    $this->nivel          = trim($conexao->escape_string($_POST["nivel"]));
  }

  function cadastrar($conexao, $nomeDaTabela) {
    $sql = "INSERT INTO $nomeDaTabela 
            (nome, email, telefone, data_nascimento, nivel)
            VALUES (
              '$this->nome',
              '$this->email',
              '$this->telefone',
              '$this->dataNascimento',
              '$this->nivel'
            )";

    $conexao->query($sql) or die($conexao->error);
  }

  function buscarAluno($conexao, $nomeDaTabela, $id) {
    $id = $conexao->escape_string($id);

    $sql = "SELECT * FROM $nomeDaTabela WHERE matricula = '$id'";
    $resultado = $conexao->query($sql) or die($conexao->error);

    return $resultado->fetch_array();
  }

  function editar($conexao, $nomeDaTabela, $id) {
    $id = $conexao->escape_string($id);

    $sql = "UPDATE $nomeDaTabela SET
              nome = '$this->nome',
              email = '$this->email',
              telefone = '$this->telefone',
              data_nascimento = '$this->dataNascimento',
              nivel = '$this->nivel'
            WHERE matricula = '$id'";

    $conexao->query($sql) or die($conexao->error);
  }

  function excluir($conexao, $nomeDaTabela, $id) {
    $id = $conexao->escape_string($id);

    $sql = "DELETE FROM $nomeDaTabela WHERE matricula = '$id'";
    $conexao->query($sql) or die($conexao->error);
  }

  function tabularDados($conexao, $nomeDaTabela) {

    echo "<table>
            <tr>
              <th>Matrícula</th>
              <th>Aluno(a)</th>
              <th>Email</th>
              <th>Telefone</th>
              <th>Data de Nascimento</th>
              <th>Nível</th>
              <th>Ações</th>
            </tr>";

    $sql = "SELECT * FROM $nomeDaTabela";
    $resultado = $conexao->query($sql) or die($conexao->error);

    while ($vetorRegistro = $resultado->fetch_array()) {

      $matric = htmlentities($vetorRegistro["matricula"], ENT_QUOTES, "UTF-8");
      $aluno  = htmlentities($vetorRegistro["nome"], ENT_QUOTES, "UTF-8");
      $email  = htmlentities($vetorRegistro["email"], ENT_QUOTES, "UTF-8");
      $tel    = htmlentities($vetorRegistro["telefone"], ENT_QUOTES, "UTF-8");

      $dataBanco = $vetorRegistro["data_nascimento"];
      $dataFormatada = date("d/m/Y", strtotime($dataBanco));
      $data = htmlentities($dataFormatada, ENT_QUOTES, "UTF-8");

      $nivel = htmlentities($vetorRegistro["nivel"], ENT_QUOTES, "UTF-8");

      echo "<tr>
              <td>$matric</td>
              <td>$aluno</td>
              <td>$email</td>
              <td>$tel</td>
              <td>$data</td>
              <td>$nivel</td>
              <td>
                <form method='post' style='display:inline;'>
                  <input type='hidden' name='id' value='$matric'>
                  <button type='submit' name='editar'>Editar</button>
                </form>

                <form method='post' style='display:inline;'>
                  <input type='hidden' name='id' value='$matric'>
                  <button type='submit' name='excluir'>Excluir</button>
                </form>
              </td>
            </tr>";
    }

    echo "</table>";
  }

}