<?php
$json_file = 'tasks.json';
$data = file_exists($json_file) ? json_decode(file_get_contents($json_file), true) : [];

// لو جاي تعديل (GET)
$task = null;
if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  foreach ($data as $t) {
    if ((int)$t['id'] === $id) {
      $task = $t;
      break;
    }
  }
}

// لو الفورم انبعت (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
  $task_title = $_POST['title'];
  $task_desc = $_POST['desc'];
  $task_date = $_POST['date'];
  $task_status = isset($_POST['status']) ? $_POST['status'] : 'inComplete';
  $image = null;

  // معالجة الصورة
  if (!empty($_FILES['image']['name'])) {
    $image = time() . '_' . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
  }

  if ($id) {
    // تعديل
    foreach ($data as $i => $t) {
      if ((int)$t['id'] === $id) {
        $data[$i]['title'] = $task_title;
        $data[$i]['description'] = $task_desc;
        $data[$i]['date'] = $task_date;
        $data[$i]['status'] = $task_status;
        if ($image) {
          $data[$i]['img_url'] = $image;
        }
        break;
      }
    }
  } else {
    // إضافة
    $newId = count($data) + 1;
    $data[] = [
      "id" => $newId,
      "title" => $task_title,
      "description" => $task_desc,
      "date" => $task_date,
      "status" => $task_status,
      "img_url" => $image,
    ];
  }

  file_put_contents($json_file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
  header('Location: index.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title><?= $task ? "Edit Task" : "Add Task" ?></title>
  <link rel="stylesheet" href="./style/index.css">
</head>
<body>
  <main class="container">
    <h1 class="title"><?= $task ? "Edit Task" : "Add Task" ?></h1>

    <form action="" method="post" enctype="multipart/form-data" class="task-form">
      <?php if ($task): ?>
        <input type="hidden" name="id" value="<?= $task['id'] ?>">
      <?php endif; ?>

      <div class="field">
        <label for="title">Title</label>
        <input type="text" name="title" id="title"
               value="<?= $task ? $task['title'] : '' ?>" required>
      </div>

      <div class="field">
        <label for="desc">Description</label>
        <textarea name="desc" id="desc" rows="4"><?= $task ? $task['description'] : '' ?></textarea>
      </div>

      <div class="row">
        <div class="field half">
          <label for="date">Date</label>
          <input type="date" name="date" id="date"
                 value="<?= $task ? $task['date'] : '' ?>">
        </div>
        <div class="field half">
          <label for="status">Status</label>
          <select name="status" id="status">
            <option value="inComplete" <?= $task && $task['status'] === 'inComplete' ? 'selected' : '' ?>>inComplete</option>
            <option value="complete" <?= $task && $task['status'] === 'complete' ? 'selected' : '' ?>>complete</option>
          </select>
        </div>
      </div>

      <div class="field">
        <label for="image">Image</label>
        <input type="file" name="image" id="image" accept="image/*">
      </div>

      <div class="actions">
        <button type="submit" class="btn"><?= $task ? "Save Changes" : "Add Task" ?></button>
        <a href="index.php" class="btn secondary">Cancel</a>
      </div>
    </form>
  </main>
</body>
</html>
