<?php
require_once __DIR__ . '/../includes/session.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

// VULNERABLE: no check that this basket_id belongs to the logged-in user (IDOR)
// VULNERABLE: no validation that quantity must be >= 0 (business logic flaw,
// same family as the Juice Shop "Payback Time" negative-price challenge)
$basket_id = (int)($data['basket_id'] ?? 0);
$quantity  = (int)($data['quantity'] ?? 1);

mysqli_query($conn, "UPDATE basket SET quantity = $quantity WHERE id = $basket_id");

echo json_encode(['success' => true, 'basket_id' => $basket_id, 'quantity' => $quantity]);
