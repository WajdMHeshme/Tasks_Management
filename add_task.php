<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $task_title = $_POST['title'];
  $task_desc = $_POST['desc'];
  $task_date = $_POST['date'];
  $task_status = 'inComplete';
  $image = $_FILES['image']['name'];
  $tmp_image = $_FILES['image']['tmp_name'];
  $destination  =  'uploads/' . $image;

  if (move_uploaded_file($tmp_image, $destination)) {
    $json_file = 'tasks.json';

    if (file_exists($json_file)) {
      $data = json_decode(file_get_contents($json_file));
    } else {
      $data = [];
    }

    $id = count($data) + 1;

    $data[] = [
      "id" => $id,
      "title" => $task_title,
      "status" => $task_status,
      "description" => $task_desc,
      "date" => $task_date,
      "img_url" => $image,
    ];

    file_put_contents($json_file, json_encode($data), true);
    header('location: index.php');
  } else {
    echo "faild!";
  }
}



?>





<!DOCTYPE html>
<html lang="ar" dir="ltr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Task Management</title>
  <link rel="stylesheet" href="./style/index.css">
</head>

<body>
  <main class="container">
    <h1 class="title">Add Task</h1>

    <form action="add_task.php" method="post" enctype="multipart/form-data" class="task-form">
      <div class="field">
        <label for="title">Title</label>
        <input type="text" name="title" id="title" placeholder="Task Title" required>
      </div>

      <div class="field">
        <label for="desc">Description</label>
        <textarea name="desc" id="desc" rows="4" placeholder="desc"></textarea>
      </div>

      <div class="row">
        <div class="field half">
          <label for="date">Date</label>
          <input type="date" name="date" id="date">
        </div>
      </div>

      <div class="field">
        <label for="image">Image</label>
        <input type="file" name="image" id="image" accept="image/*">
      </div>

      <div class="actions">
        <button type="submit" class="btn">Add</button>
        <a href="index.php" class="btn secondary">Tasks List</a>
      </div>
    </form>

  </main>
</body>

</html>