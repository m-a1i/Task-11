<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

$host = 'localhost';
$db   = 'salon_cms';
$user = 'root'; 
$pass = '';     
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "API layer disconnected from MySQL node: " . $e->getMessage()]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        // Collect operational category filtration inputs securely if provided (Optional Requirement)
        $category = isset($_GET['category']) ? trim($_GET['category']) : 'All';

        if ($category !== 'All') {
            $stmt = $pdo->prepare("SELECT * FROM services WHERE category = :category ORDER BY id DESC");
            $stmt->execute([':category' => htmlspecialchars($category)]);
        } else {
            $stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC");
        }

        $all_services = $stmt->fetchAll();

        http_response_code(200);
        echo json_encode($all_services);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Transaction error inside services schema context: " . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "HTTP Method not accepted on this transactional layer."]);
}
?>
