<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT id, nombre, correo, creado_en FROM personas ORDER BY id DESC');
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');

    if ($nombre === '' || $correo === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Nombre y correo son obligatorios.']);
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO personas (nombre, correo) VALUES (:nombre, :correo)');
    $stmt->execute([
        'nombre' => $nombre,
        'correo' => $correo,
    ]);

    echo json_encode(['ok' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Metodo no permitido.']);
