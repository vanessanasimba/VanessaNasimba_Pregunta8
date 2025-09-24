<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>API RESTful Demo</title>
</head>
<body>
    <h1>Demo API REST con PHP (GET y POST)</h1>

    <!-- Formulario POST para crear producto -->
    <h2>Crear producto (POST)</h2>
    <form method="POST" action="endpoint.php">
        <input type="hidden" name="endpoint" value="productos">
        <label>Nombre: <input type="text" name="nombre" required></label><br><br>
        <label>Precio: <input type="number" name="precio" required></label><br><br>
        <button type="submit">Crear</button>
    </form>

    <hr>

    <!-- Formulario GET para consultar productos -->
    <h2>Consultar productos (GET)</h2>
    <form method="GET" action="endpoint.php">
        <input type="hidden" name="endpoint" value="productos">
        <label>ID del producto (opcional): <input type="number" name="id"></label><br><br>
        <button type="submit">Consultar</button>
    </form>
</body>
</html>
