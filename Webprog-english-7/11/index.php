<?php
    session_start();

    $id = $_SESSION["user_id"] ?? -1;
    
    if ($id === -1){
        header("location: login.php");
        exit();
    } 

    $pdo = new PDO("sqlite:database.sqlite");
    $stmt = $pdo -> prepare("SELECT * FROM users WHERE id = :id");
    $stmt -> execute(["id" => $id]);
    $user = $stmt -> fetch();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hello, <?= $user["username"] ?>!</h1>

    <a href="logout.php">Logout</a>
</body>
</html>