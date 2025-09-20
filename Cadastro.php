<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

$objPDO = new PDO(
        "pgsql:host=localhost;port=5432;dbname=GiveLifeBackToMusic",
        "postgres",
        "pgadmin");

$objPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    $sql = $objPDO->prepare("INSERT INTO Cadastros (NomeUsua, email, senha) VALUES (:nome, :email, :senha)");
    $sql->bindParam('nome', $nome);
    $sql->bindParam('email', $email);
    $sql->bindParam('senha', $senha);
    $sql->execute();

    echo "Usuário cadastrado com sucesso!";
} 
catch (PDOException $e) {
    if ($e->getCode() == "23505") {
        echo "Este email já está cadastrado!";
    } else {
        echo "Erro: " . $e->getMessage();
    };

}

?>