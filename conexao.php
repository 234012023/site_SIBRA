<?php
$host = "localhost";
$port = "5432";
$dbname = "mesquita";
$user = "postgres";     
$password = "doutor1049";    

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conn) {
    die("Erro na conexão com o banco de dados.");
}
?>
