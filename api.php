<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

try {
    $pdo = new PDO(
        "mysql:host=database-5020300101.webspace-host.com;dbname=dbs15597993;charset=utf8",
        "dbu4675394",
        "qE3dU=fE8h)aL{V9",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );


//----------------
//locations
//----------------
    if (isset($_GET['locations'])) {
        $stmt = $pdo->query("SELECT * FROM locations");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }



    $action = $_GET['action'] ?? '';
    if ($action === 'models') {
        $stmt = $pdo->prepare("SELECT DISTINCT model FROM springs WHERE vendor=?");
        $stmt->execute([$_GET['vendor'] ?? '']);
        echo json_encode($stmt->fetchAll(PDO::FETCH_COLUMN));
        exit;
    }


    echo json_encode(["error" => "invalid action"]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "error" => $e->getMessage()
    ]);
}