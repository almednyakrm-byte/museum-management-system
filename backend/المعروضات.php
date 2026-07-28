<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Validate and sanitize input
    $id = isset($input['id']) ? intval($input['id']) : null;

    // Check if user is admin
    if ($_SESSION['role'] != 'admin' && $id !== null) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('SELECT * FROM المعروضات');
    $stmt->execute();

    // Fetch results
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Output results
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($results);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate and sanitize input
    $name = isset($input['name']) ? trim($input['name']) : null;
    $description = isset($input['description']) ? trim($input['description']) : null;
    $price = isset($input['price']) ? floatval($input['price']) : null;

    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('INSERT INTO المعروضات (name, description, price) VALUES (:name, :description, :price)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);

    // Execute query
    if ($stmt->execute()) {
        // Output result
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Item created successfully'));
        exit;
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
        exit;
    }
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Validate and sanitize input
    $id = isset($input['id']) ? intval($input['id']) : null;
    $name = isset($input['name']) ? trim($input['name']) : null;
    $description = isset($input['description']) ? trim($input['description']) : null;
    $price = isset($input['price']) ? floatval($input['price']) : null;

    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('UPDATE المعروضات SET name = :name, description = :description, price = :price WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);

    // Execute query
    if ($stmt->execute()) {
        // Output result
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Item updated successfully'));
        exit;
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
        exit;
    }
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Validate and sanitize input
    $id = isset($input['id']) ? intval($input['id']) : null;

    // Check if user is admin
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('DELETE FROM المعروضات WHERE id = :id');
    $stmt->bindParam(':id', $id);

    // Execute query
    if ($stmt->execute()) {
        // Output result
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Item deleted successfully'));
        exit;
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
        exit;
    }
}