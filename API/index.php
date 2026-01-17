<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$config = require __DIR__ . '/config/db.php';
require __DIR__ . '/Database.php';

$db = new Database($config);
$conn = $db->conn;

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
$path = explode('/', trim($requestUri, '/'));

/**
 * CREATE USER
 * POST /api/user/save
 */
if ($method === 'POST' && $requestUri === '/api/user/save') {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(["message" => "Invalid JSON"]);
        exit();
    }

    $sql = "INSERT INTO user (name, email, mobile)
            VALUES (:name, :email, :mobile)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':name'   => $data['name'],
        ':email'  => $data['email'],
        ':mobile' => $data['mobile'],
    ]);

    echo json_encode(["message" => "User saved"]);
    exit();
}

/**
 * GET USERS
 * GET /api/user
 * GET /api/user/{id}
 */
if ($method === 'GET' && $path[0] === 'api' && $path[1] === 'user') {

    if (isset($path[2]) && is_numeric($path[2])) {

        $stmt = $conn->prepare("SELECT * FROM user WHERE id = :id");
        $stmt->execute([':id' => $path[2]]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode($user);
        exit();
    }

    $stmt = $conn->query("SELECT * FROM user");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit();
}

/**
 * UPDATE USER
 * PUT /api/user/{id}/edit
 */
if ($method === 'PUT' && $path[0] === 'api' && $path[1] === 'user' && isset($path[2])) {

    $data = json_decode(file_get_contents("php://input"), true);
    $id = $path[2];

    if (!$data) {
        http_response_code(400);
        echo json_encode(["message" => "Invalid JSON"]);
        exit();
    }

    $sql = "UPDATE user
            SET name = :name, email = :email, mobile = :mobile
            WHERE id = :id";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id'     => $id,
        ':name'   => $data['name'],
        ':email'  => $data['email'],
        ':mobile' => $data['mobile'],
    ]);

    echo json_encode(["message" => "User updated"]);
    exit();
}

if($method === "DELETE"  && $path[0] === 'api' && $path[1] === 'user' && isset($path[2])) {
   
    $id = $path[2];
    $sql = "DELETE FROM user WHERE id = :id";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':id'     => $id,     
    ]);

    echo json_encode(["message" => "User DELETED"]);
    exit();
}

/**
 * FALLBACK
 */
http_response_code(404);
echo json_encode(["message" => "Route not found"]);
