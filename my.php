<?php
// ba_handler.php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['error' => 'Only POST allowed']));
}

$action = $_POST['action'] ?? '';
$query = $_POST['query'] ?? '';

if (!$action || !$query) {
    die(json_encode(['error' => 'Missing parameters']));
}

$host = $_POST['host'] ?? '127.0.0.1';
$database = $_POST['database'] ?? 'modificaterp';
$user = $_POST['user'] ?? 'root';
$password = $_POST['password'] ?? '';
$port = intval($_POST['port'] ?? 3306);

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    if ($action === 'query') {
        if (strpos($query, 'SELECT') === 0) {
            $stmt = $pdo->query($query);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $results]);
        }
        else {
            $stmt = $pdo->prepare($query);
            $stmt->execute();
            echo json_encode(['success' => true, 'affected' => $stmt->rowCount()]);
        }
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
