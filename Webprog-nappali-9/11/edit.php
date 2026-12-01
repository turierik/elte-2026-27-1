<?php
    session_start();
    $user_id = $_SESSION["user_id"] ?? -1;
    if ($user_id === -1){
        header("location: login.php");
        exit();
    }


    $id = $_GET["id"] ?? -1;
    $pdo = new PDO("sqlite:database.sqlite");
    $stmt = $pdo -> prepare("SELECT * FROM people WHERE id = :id AND user_id = :user_id");
    $stmt -> execute(["id" => $id, "user_id" => $user_id]);
    $p = $stmt -> fetch(); // vigyázz, hogy lehet nem létezik ilyen id-vel ember vagy nem én hoztam létre :)
    if ($p === false){
        echo "Nincs ilyen ID!";
        exit();
    }
    if ($_POST){
        $name = $_POST["name"] ?? "";
        $age  = $_POST["age"]  ?? "";
        $errors = [];
        // VALIDÁLJ!
        if (count($errors) === 0){
            $stmt = $pdo -> prepare("UPDATE people SET name = :name, age = :age WHERE id = :id");
            $stmt -> execute(["name" => $name, "age" => $age, "id" => $id]);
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
    <form action="edit.php?id=<?= $id ?>" method="POST">
        Name: <input type="text" required name="name"
           value="<?= $p["name"] ?>"><br>
        Age:  <input type="number" required min="0" max="99" name="age"
           value="<?= $p["age"] ?>"><br>
        <button>Save</button>
    </form>
</body>
</html>