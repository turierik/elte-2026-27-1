<?php
  $id = $_GET["id"] ?? -1;
  $pdo = new PDO("sqlite:database.sqlite");
  $stmt = $pdo -> prepare("SELECT * FROM members WHERE id = :id");
  $stmt -> execute(["id" => $id]);
  $member = $stmt -> fetch();
  $stmt = $pdo -> prepare("SELECT * FROM ideas WHERE for_member_id = :id ORDER BY status DESC");
  $stmt -> execute(["id" => $id]);
  $ideas = $stmt -> fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gift list</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <h1>Ideas for <?= $member["name"] ?></h1>
  <a href="index.php">Back to main page</a>
  <form action="add.php?for=<?= $id ?>" method="post">
    <fieldset>
      <legend>New idea</legend>
      Idea: <input type="text" name="idea" required> <br>
      <button name="function-add" type="submit">Add new idea</button>
    </fieldset>
  </form>
  <ul>
    <?php foreach($ideas as $idea): ?>
      <li class="<?= $idea["status"] ?>">
        <?= $idea["name"] ?>
        <?php if ($idea["status"] === "new"): ?>
          <form action="edit.php" method="post">
            <input type="hidden" name="idea-id" value="<?= $idea["id"] ?>">
            <button type="submit" name="function-ok">Got it!</button>
            <button type="submit" name="function-discard">Discard it!</button>
          </form>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>