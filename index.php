<?php

$json_file = 'tasks.json';

if (file_exists($json_file)) {
    $data = file_get_contents($json_file);
    $tasks = json_decode($data, true);

    if (!empty($tasks)) {

        echo "<a href='add_task.php' style='
    display:inline-block;
    padding:8px 16px;
    background:#3498db;
    color:#fff;
    text-decoration:none;
    border-radius:6px;
    font-family:sans-serif;
    font-size:14px;
    margin-top: 12px;
    margin-bottom: 12px;
'>

Addition page</a>";
        echo "<table border='1' cellspacing='0' cellpadding='10' style='width:100%; text-align:center; border-collapse:collapse;'>";
        echo "<tr style='background:#f4f4f4;'>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Date</th>
                <th>Status</th>
                <th>Image</th>
                <th>Actions</th>
              </tr>";

foreach ($tasks as $task) {
    $id = $task['id'];
    $title = $task['title'];
    $desc = $task['description'];
    $date = $task['date'];
    $status = isset($task['status']) ? $task['status'] : 'inComplete';
    $image = $task['img_url'];

    echo "<tr>
            <td>{$id}</td>
            <td>{$title}</td>
            <td>{$desc}</td>
            <td>{$date}</td>
            <td>{$status}</td>
            <td><img src='uploads/{$image}' width='100' height='80' style='object-fit:cover;'></td>
            <td>
              <a href='show.php?id={$id}' style='display:inline-block; padding:6px 12px; background-color:#007bff; color:#fff; text-decoration:none; border-radius:5px; font-size:14px; font-family:Arial, sans-serif; margin-right:6px;'>Show</a>
              <a href='edit_task.php?id={$id}' style='display:inline-block; padding:6px 12px; background-color:#007bff; color:#fff; text-decoration:none; border-radius:5px; font-size:14px; font-family:Arial, sans-serif; margin-right:6px;'>Edit</a>
              <a href='delete_task.php?id={$id}' onclick=\"return confirm('Are you sure you want to delete this task?');\" style='display:inline-block; padding:6px 12px; background-color:#e74c3c; color:#fff; text-decoration:none; border-radius:5px; font-size:14px; font-family:Arial, sans-serif;'>Delete</a>
            </td>
          </tr>";
}


        echo "</table>";
    } else {
        echo "<p>No Tasks Added !</p>";
    }
}
