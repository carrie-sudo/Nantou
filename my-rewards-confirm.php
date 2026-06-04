<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['redemption_id'] ?? null;

    if ($id) {
        $stmt = $pdo->prepare("UPDATE redemptions SET claimed = 1 WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            header('Location: my-rewards.php?success=1');
            exit;
        } else {
            echo "更新失敗";
        }
    } else {
        echo "資料不完整";
    }
}
?>
