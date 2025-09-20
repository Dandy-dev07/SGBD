<?php

// Configuração da conexão com o banco de dados
$host = "localhost";
$port = "5432";
$dbname = "GiveLifeBackToMusic";
$user = "postgres";
$password = "pgadmin";

// Criando a conexão com PDO
$dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";
$pdo = new PDO($dsn, $user, $password);

// Verifica se os dados foram enviados via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"] ?? '';
    $senha = $_POST["senha"] ?? '';
    
   // if (empty($nome) || empty($senha)) {
     //   header("Location: frmlogin.php"); // Redireciona para a tela de login
       // exit();
    //}
    
    // Consulta para validar o usuário no banco de dados
    $query = "SELECT * FROM cadastros WHERE email = :email AND senha = :senha";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':senha', $senha, PDO::PARAM_STR);
    $stmt->execute();
    
    // Verifica se encontrou um registro
    if ($stmt->rowCount() > 0) {
        setcookie("email", $email, time() + 3600, "/"); // Define cookie para 1 hora
        setcookie("senha", $senha, time() + 3600, "/"); // Define cookie para 1 hora
        header("Location: TELA INICIAL.HTML"); // Redireciona para o menu do cliente
        exit();
    } else {
     echo "Erro de conexão: ";
        exit();
    }
}
?>