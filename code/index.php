<?php
header("Content-Type: application/json");
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$config = require '_dbconf.php';

$conn = new mysqli(
    $config['DB_HOST'],
    $config['DB_USER'],
    $config['DB_PASS'],
    $config['DB_NAME']
);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(['error' => 'Database connection failed']));
}

$validToken = "mysecrettoken123";
function checkAuth() {
    global $validToken;
    $headers = getallheaders();
    if (!isset($headers['Authorization']) || $headers['Authorization'] !== "Bearer " . $validToken) {
        http_response_code(403);
        echo json_encode(["error" => "Unauthorized"]);
        exit;
    }
}

function getJsonBody() {
    $body = file_get_contents("php://input");
    $data = json_decode($body, true);

    if ($data === null) {
        echo json_encode([
            "error" => "Invalid JSON",
            "raw" => $body,
            "json_last_error" => json_last_error_msg()
        ]);
        exit;
    }

    return $data;
}


$requestMethod = $_SERVER['REQUEST_METHOD'];
$requestUri = explode("/", trim($_SERVER['REQUEST_URI'], "/"));

if ($requestUri[0] === "items") {
    switch ($requestMethod) {
        case "GET":
            if (isset($requestUri[1])) {
                $id = (int)$requestUri[1];
                $stmt = $conn->prepare("SELECT * FROM items WHERE id=?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $res = $stmt->get_result()->fetch_assoc();
                echo json_encode($res ?: ["error" => "Item not found"]);
            } else {
                $res = $conn->query("SELECT * FROM items");
                echo json_encode($res->fetch_all(MYSQLI_ASSOC));
            }
            break;

        case "POST":
            $data = getJsonBody();
            if (!isset($data['name'])) {
                http_response_code(400);
                echo json_encode(["error" => "Missing 'name'"]);
                break;
            }
            $stmt = $conn->prepare("INSERT INTO items (name) VALUES (?)");
            $stmt->bind_param("s", $data['name']);
            $stmt->execute();
            echo json_encode(["message" => "Item created", "id" => $stmt->insert_id]);
            break;

        case "PUT":
            if (!isset($requestUri[1])) {
                http_response_code(400);
                echo json_encode(["error" => "Missing ID"]);
                break;
            }
            $id = (int)$requestUri[1];
            $data = getJsonBody();
            $stmt = $conn->prepare("UPDATE items SET name=? WHERE id=?");
            $stmt->bind_param("si", $data['name'], $id);
            $stmt->execute();
            echo json_encode(["message" => "Item updated"]);
            break;

        case "DELETE":
            checkAuth();
            if (!isset($requestUri[1])) {
                http_response_code(400);
                echo json_encode(["error" => "Missing ID"]);
                break;
            }
            $id = (int)$requestUri[1];
            $stmt = $conn->prepare("DELETE FROM items WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            echo json_encode(["message" => "Item deleted"]);
            break;

        default:
            http_response_code(405);
    }
}

elseif ($requestUri[0] === "lists") {
    switch ($requestMethod) {
        case "GET":
            if (isset($requestUri[1])) {
                $id = (int)$requestUri[1];
                $stmt = $conn->prepare("SELECT * FROM lists WHERE id=?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $res = $stmt->get_result()->fetch_assoc();
                echo json_encode($res ?: ["error" => "List not found"]);
            } else {
                $res = $conn->query("SELECT * FROM lists");
                echo json_encode($res->fetch_all(MYSQLI_ASSOC));
            }
            break;

        case "POST":
            $data = getJsonBody();
            if (!isset($data['name'])) {
                http_response_code(400);
                echo json_encode(["error" => "Missing 'name'"]);
                break;
            }
            $stmt = $conn->prepare("INSERT INTO lists (name) VALUES (?)");
            $stmt->bind_param("s", $data['name']);
            $stmt->execute();
            echo json_encode(["message" => "List created", "id" => $stmt->insert_id]);
            break;

        case "PUT":
            if (!isset($requestUri[1])) {
                http_response_code(400);
                echo json_encode(["error" => "Missing ID"]);
                break;
            }
            $id = (int)$requestUri[1];
            $data = getJsonBody();
            $stmt = $conn->prepare("UPDATE lists SET name=? WHERE id=?");
            $stmt->bind_param("si", $data['name'], $id);
            $stmt->execute();
            echo json_encode(["message" => "List updated"]);
            break;

        case "DELETE":
            checkAuth();
            if (!isset($requestUri[1])) {
                http_response_code(400);
                echo json_encode(["error" => "Missing ID"]);
                break;
            }
            $id = (int)$requestUri[1];
            $stmt = $conn->prepare("DELETE FROM lists WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            echo json_encode(["message" => "List deleted"]);
            break;

        default:
            http_response_code(405);
    }
}

else {
    http_response_code(404);
    echo json_encode(["error" => "Endpoint not found"]);
}
$conn->close();
?>