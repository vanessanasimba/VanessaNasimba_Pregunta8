<?php
// api.php
header("Content-Type: application/json; charset=UTF-8");

$productos = [
    1 => ["id" => 1, "nombre" => "Laptop", "precio" => 800],
    2 => ["id" => 2, "nombre" => "Teléfono", "precio" => 500],
    3 => ["id" => 3, "nombre" => "Tablet", "precio" => 300]
];

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if (isset($_GET['endpoint']) && $_GET['endpoint'] === 'productos') {
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            if (isset($productos[$id])) {
                echo json_encode($productos[$id]);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "Producto no encontrado"]);
            }
        } else {
            echo json_encode(array_values($productos));
        }
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Parámetro 'endpoint' inválido"]);
    }
}

elseif ($method === 'POST') {
    if (isset($_POST['endpoint']) && $_POST['endpoint'] === 'productos') {
        $nombre = $_POST['nombre'] ?? null;
        $precio = $_POST['precio'] ?? null;

        if ($nombre && $precio) {
            $nuevoId = count($productos) + 1;
            $nuevoProducto = ["id" => $nuevoId, "nombre" => $nombre, "precio" => (float)$precio];
            echo json_encode([
                "mensaje" => "Producto creado con éxito",
                "producto" => $nuevoProducto
            ]);
        } else {
            http_response_code(400);
            echo json_encode(["error" => "Datos incompletos"]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Parámetro 'endpoint' inválido"]);
    }
}

else {
    http_response_code(405);
    echo json_encode(["error" => "Método no soportado"]);
}
