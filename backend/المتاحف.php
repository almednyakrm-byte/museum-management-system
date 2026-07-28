<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get') {
    // Validate user role
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get all museums
    $stmt = $pdo->prepare('SELECT * FROM museums');
    $stmt->execute();
    $museums = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return museums
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($museums);
} elseif (isset($_GET['action']) && $_GET['action'] == 'getById') {
    // Validate user role
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get museum by ID
    $id = $_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM museums WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $museum = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return museum
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($museum);
} elseif (isset($_GET['action']) && $_GET['action'] == 'getByFilter') {
    // Validate user role
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get museums by filter
    $filter = $_GET['filter'];
    $stmt = $pdo->prepare('SELECT * FROM museums WHERE name LIKE :filter');
    $stmt->bindParam(':filter', '%' . $filter . '%');
    $stmt->execute();
    $museums = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return museums
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($museums);
}

// Handle POST request
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    // Validate user role
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['address'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Sanitize input data
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $address = filter_var($inputData['address'], FILTER_SANITIZE_STRING);

    // Insert museum
    $stmt = $pdo->prepare('INSERT INTO museums (name, address) VALUES (:name, :address)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':address', $address);
    $stmt->execute();

    // Return museum ID
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $pdo->lastInsertId()]);
}

// Handle PUT request
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    // Validate user role
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['address'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $address = filter_var($inputData['address'], FILTER_SANITIZE_STRING);

    // Update museum
    $stmt = $pdo->prepare('UPDATE museums SET name = :name, address = :address WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':address', $address);
    $stmt->execute();

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Museum updated successfully']);
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    // Validate user role
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);

    // Delete museum
    $stmt = $pdo->prepare('DELETE FROM museums WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Museum deleted successfully']);
}