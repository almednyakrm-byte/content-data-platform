<?php

require_once 'db.php';

// Get user role from session
$userRole = $_SESSION['userRole'];

// Check if user is logged in
if (!isset($_SESSION['loggedIn'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input parameters
    $id = isset($inputData['id']) ? intval($inputData['id']) : null;

    // Check if user is admin for edit/deletion
    if ($id && $userRole !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    try {
        // Prepare select statement
        $stmt = $pdo->prepare('SELECT * FROM محتويات WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Fetch data
        $data = $stmt->fetch();

        // Check if data exists
        if ($data) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($data);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(array('error' => 'Not Found'));
        }
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input parameters
    $title = isset($inputData['title']) ? trim($inputData['title']) : null;
    $description = isset($inputData['description']) ? trim($inputData['description']) : null;

    // Check if user is admin for edit/deletion
    if ($userRole !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    try {
        // Prepare insert statement
        $stmt = $pdo->prepare('INSERT INTO محتويات (title, description) VALUES (:title, :description)');
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->execute();

        // Get inserted ID
        $id = $pdo->lastInsertId();

        // Return inserted data
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('id' => $id, 'title' => $title, 'description' => $description));
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate and sanitize input parameters
    $id = isset($inputData['id']) ? intval($inputData['id']) : null;
    $title = isset($inputData['title']) ? trim($inputData['title']) : null;
    $description = isset($inputData['description']) ? trim($inputData['description']) : null;

    // Check if user is admin for edit/deletion
    if ($id && $userRole !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    try {
        // Prepare update statement
        $stmt = $pdo->prepare('UPDATE محتويات SET title = :title, description = :description WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->execute();

        // Check if data exists
        $stmt = $pdo->prepare('SELECT * FROM محتويات WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $data = $stmt->fetch();

        if ($data) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($data);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(array('error' => 'Not Found'));
        }
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate and sanitize input parameters
    $id = isset($inputData['id']) ? intval($inputData['id']) : null;

    // Check if user is admin for edit/deletion
    if ($id && $userRole !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    try {
        // Prepare delete statement
        $stmt = $pdo->prepare('DELETE FROM محتويات WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Return success message
        http_response_code(204);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Deleted successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Return error for unsupported methods
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Method Not Allowed'));
}