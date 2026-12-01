<?php
    session_start();
    $username = mb_strtolower($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $errors = [];
    if ($_POST){
        $pdo = new PDO("sqlite:database.sqlite");

        if ($password === "")
            $errors["password"] = "Password cannot be empty.";

        if ($username === "")
            $errors["username"] = "Username cannot be empty.";
        else if (count($errors) === 0){
            $stmt = $pdo -> prepare("SELECT * FROM users WHERE username = :username");
            $stmt -> execute(["username" => $username]);
            $result = $stmt -> fetchAll();
            if (count($result) > 0){
                $user = $result[0];
                if (password_verify($password, $user["password"])){
                    // mehet a menet
                    $_SESSION["user_id"] = $user["id"];
                    header("location: index.php");
                    exit();
                } else $errors["login"] = "Username and/or password incorrect.";
            } else $errors["login"] = "Username and/or password incorrect.";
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
    <form action="login.php" method="POST">
        <?= $errors["login"] ?? "" ?><br>
        Username: <input type="text" name="username" value="<?= $username ?>">
        <?= $errors["username"] ?? "" ?>
        <br>
        Password: <input type="password" name="password">
        <?= $errors["password"] ?? "" ?>
        <br>
        <button type="submit">Login</button>
    </form>    
</body>
</html>