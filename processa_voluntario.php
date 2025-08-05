<?php

include 'conexao.php';


$nome          = $_POST['nome'];
$sobrenome     = $_POST['sobrenome'];
$email         = $_POST['email'];
$telefone      = $_POST['telefone'];
$data_nascimento = $_POST['data_nascimento'];
$profissao     = $_POST['profissao'];
$interesses    = $_POST['interesses'];

$query = "INSERT INTO voluntario (nome, sobrenome, email, telefone, data_nascimento, profissao, interesses)
          VALUES ($1, $2, $3, $4, $5, $6, $7)";
$result = pg_query_params(
    $conn, $query,
    array($nome, $sobrenome, $email, $telefone, $data_nascimento, $profissao, $interesses)
);

if ($result) {
    echo "<script>alert('Cadastro realizado com sucesso!');window.location='../voluntario.html';</script>";
} else {
    echo "<script>alert('Erro ao cadastrar. Confira os dados e tente novamente.');history.back();</script>";
}
?>
