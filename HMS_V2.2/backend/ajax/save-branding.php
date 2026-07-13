<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
ensureSession();
ob_start();

header('Content-Type: application/json');

if (empty($_SESSION['admin_id'])) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    $pdo = getDBConnection();
    $hospitalId = (int)($_SESSION['hospital_id'] ?? 0);

    if ($hospitalId === 0) {
        // Super admin trying to save global branding? Or maybe super admin cannot save?
        echo json_encode(['success' => false, 'message' => 'Super admin cannot modify hospital branding globally here. Select a specific hospital first.']);
        exit;
    }

    $hospitalName = $_POST['hospitalName'] ?? '';
    $address = $_POST['address'] ?? '';
    $contactNumber = $_POST['contactNumber'] ?? '';
    $email = $_POST['email'] ?? '';
    // Optional: handle logoUrl or file upload if provided

    $stmt = $pdo->prepare("
        UPDATE hospital 
        SET name = :name, 
            address1 = :address, 
            mobile = :phone, 
            email = :email 
        WHERE hospital_id = :id
    ");

    $stmt->execute([
        ':name' => $hospitalName,
        ':address' => $address,
        ':phone' => $contactNumber,
        ':email' => $email,
        ':id' => $hospitalId
    ]);

    ob_clean();
    echo json_encode(['success' => true, 'message' => 'Branding settings updated successfully']);

} catch (Exception $e) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
