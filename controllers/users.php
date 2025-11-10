<?php
require_once __DIR__ . '/../config/config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($data ?: ["message" => "User not found"]);
        } else {
            $stmt = $conn->query("SELECT * FROM users");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data);
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        if (!empty($input['username']) && !empty($input['email']) && !empty($input['password'])) {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([
                $input['username'],
                $input['email'],
                password_hash($input['password'], PASSWORD_BCRYPT)
            ]);
            echo json_encode(["message" => "User created successfully"]);
        } else {
            echo json_encode(["message" => "Invalid input"]);
        }
        break;

    case 'PUT':
        $input = json_decode(file_get_contents("php://input"), true);
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
            $stmt->execute([
                $input['username'],
                $input['email'],
                password_hash($input['password'], PASSWORD_BCRYPT),
                $id
            ]);
            echo json_encode(["message" => "User updated successfully"]);
        } else {
            echo json_encode(["message" => "User ID not provided"]);
        }
        break;

    case 'DELETE':
        if (isset($_GET['id'])) {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            echo json_encode(["message" => "User deleted successfully"]);
        } else {
            echo json_encode(["message" => "User ID not provided"]);
        }
        break;

    default:
        echo json_encode(["message" => "Method not allowed"]);
        break;
}
?>
