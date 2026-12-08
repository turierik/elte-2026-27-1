<?php
    $for = $_GET["for"] ?? -1;
    $idea = $_POST["idea"] ?? "";
    $pdo = new PDO("sqlite:database.sqlite");
    $stmt = $pdo -> prepare("INSERT INTO ideas (for_member_id, name, status) VALUES (:for_member_id, :name, :status)");
    $stmt -> execute(["for_member_id" => $for, "name" => $idea, "status" => "new"]);
    header("location: member.php?id=$for")
?>