<?php
$id = $_GET['id'];

$json_file = 'tasks.json';
if (file_exists($json_file)) {
    $data = file_get_contents($json_file);
    $tasks = json_decode($data, true);

    foreach ($tasks as $task) {
        if ($task['id'] == $id) {
            $title = $task['title'];
            $desc = $task['description'];
            $date = $task['date'];
            $status = isset($task['status']) ? $task['status'] : 'inComplete';
            $image = $task['img_url'];
            echo "<a href ='index.php' style='
    display:inline-block;
    padding:8px 16px;
    background:#3498db;
    color:#fff;
    text-decoration:none;
    border-radius:6px;
    font-family:sans-serif;
    font-size:14px;
    margin-top: 12px;
    margin-bottom: 12px;'>Back To List</a>";
            echo "<table border='1' cellspacing='0' cellpadding='10' style='width:100%; text-align:center; border-collapse:collapse;'>";
            echo "<tr style='background:#f4f4f4;'>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Image</th>
                  </tr>";
            echo "<tr>
                    <td>{$id}</td>
                    <td>{$title}</td>
                    <td>{$desc}</td>
                    <td>{$date}</td>
                    <td>{$status}</td>
                    <td><img src='uploads/{$image}' width='100' height='80' style='object-fit:cover;'></td>
                  </tr>";
            echo "</table>";
            break;
        }
    }
}
