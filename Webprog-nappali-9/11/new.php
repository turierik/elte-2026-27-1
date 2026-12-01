<?php
    session_start();
    $user_id = $_SESSION["user_id"] ?? -1;
    if ($user_id === -1){
        header("location: login.php");
        exit();
    }

    $name = $_POST["name"] ?? "";
    $age  = $_POST["age"] ?? "";
    $errors = [];
    if ($_POST){
        // do your validation
        if (count($errors) === 0){
            // mehet bele az adatbázisba
            $pdo = new PDO("sqlite:database.sqlite");
            $stmt = $pdo -> prepare("INSERT INTO people (name, age, user_id) VALUES (:name, :age, :user_id)");
            $stmt -> execute(["name" => $name, "age" => $age, "user_id" => $user_id]);
            header("location: index.php");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="new.php" method="POST">
        Name: <input type="text" required name="name"><br>
        Age:  <input type="number" required min="0" max="99" name="age"><br>
        <button>Save</button>
    </form>
</body>
</html>