<?php
$json_file = 'tasks.json';
$id = $_GET['id'];

$filterTasks = [];

if (file_exists($json_file)) {
    $data = file_get_contents($json_file);
    $tasks = json_decode($data , true);

    foreach ($tasks as $task) {
        if ($task['id'] != $id) {
            $filterTasks[] = $task;
        }
    }

    file_put_contents($json_file ,json_encode($filterTasks));
    header('location: index.php');
    exit;
}