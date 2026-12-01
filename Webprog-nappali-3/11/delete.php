<?php
    session_start();

    $user_id = $_SESSION["user_id"] ?? -1;
    if ($user_id === -1){
        header("location: login.php");
        exit();
    }

    $id = $_GET["id"] ?? -1;
    $pdo = new PDO("sqlite:database.sqlite");
    $stmt = $pdo -> prepare("DELETE FROM people WHERE id = :id AND user_id = :user_id");
    $stmt -> execute(["id" => $id, "user_id" => $user_id]);
    header("location: index.php");
?>