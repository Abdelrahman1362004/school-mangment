<?php
include("../conect.php");
$conect = new conect();
$request = $_SERVER['REQUEST_METHOD'];

if ($request == "GET") {
    $students = $conect->select('class_room_info');
    if (count($students) > 0) {
        print json_encode($students);
    } else {
        print json_encode(['message' => "error"]);
    }
}

if ($request == "POST") {
    if ($conect->insert($_POST, 'class_room_info')) {
        print json_encode(['message' => "class room add success"]);
    } else {
        print json_encode(['message' => "error"]);
    }
}

if ($request == "DELETE") {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? ($_GET['id'] ?? null);

    if ($id && $conect->delete('class_room_info', (int)$id)) {
        print json_encode(["message" => "delete success"]);
    } else {
        print json_encode(["message" => "error"]);
    }
}
?>
