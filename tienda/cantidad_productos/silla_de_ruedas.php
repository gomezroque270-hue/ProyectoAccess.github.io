<?php
// 1. Incluir la conexión a la base de datos
include 'conexion.php';

// ID del producto 'Silla de Ruedas' (ajusta este ID si es necesario)
$producto_id = 1; 

// Precio fijo del producto (simulado para la interfaz)
$precio = 500000;

// --- Lógica para procesar la compra (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comprar'])) {
    // Iniciar transacción para asegurar que la lectura y la escritura sean atómicas (opcional pero recomendado)
    $conn->begin_transaction();

    // Consulta para obtener la cantidad actual y bloquear la fila para actualización
    $sql_select = "SELECT cantidad FROM productos WHERE id = $producto_id FOR UPDATE";
    $result = $conn->query($sql_select);
    $producto = $result->fetch_assoc();
    $cantidad_actual = $producto['cantidad'];

    if ($cantidad_actual > 0) {
        // Reducir la cantidad en 1
        $sql_update = "UPDATE productos SET cantidad = cantidad - 1 WHERE id = $producto_id";
        
        if ($conn->query($sql_update) === TRUE) {
            $conn->commit();
            // Redirigir para evitar resubmit al recargar
            header("Location: silla_de_ruedas.php?success=1");
            exit();
        } else {
            $conn->rollback();
            $mensaje = "Error al procesar la compra: " . $conn->error;
        }
    } else {
        $conn->rollback();
        $mensaje = "Producto agotado, no se puede comprar.";
    }
}

// --- Lógica para obtener la cantidad de stock (GET / POST después de la compra) ---
$sql_stock = "SELECT cantidad, nombre FROM productos WHERE id = $producto_id";
$result_stock = $conn->query($sql_stock);
$stock_data = $result_stock->fetch_assoc();
$stock_disponible = $stock_data['cantidad'] ?? 0;
$nombre_producto = $stock_data['nombre'] ?? 'Producto Desconocido';

// ************************************************
// APARTADO NUEVO: RUTA DE LA IMAGEN DEL PRODUCTO
// Puedes hacer que esta ruta sea dinámica (desde la DB) o dejarla fija.
$ruta_imagen_producto = "silla_de_ruedas.webp"; 
// ************************************************
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprar <?= $nombre_producto ?></title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; flex-direction: column; align-items: center; padding: 50px; background-color: #f4f4f9; }
        .product-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        h2 { color: #333; }
        .product-image-container { margin-bottom: 20px; } /* Nuevo estilo para el contenedor de la imagen */
        .product-image { max-width: 100%; height: auto; border-radius: 5px; border: 1px solid #eee; } /* Estilo para la imagen */
        .price { font-size: 2em; color: #4CAF50; margin: 10px 0; font-weight: bold; }
        .stock { font-size: 1.2em; margin-bottom: 20px; color: <?= ($stock_disponible > 5) ? '#28a745' : '#dc3545' ?>; }
        button { padding: 10px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px; font-size: 1.1em; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .mensaje { margin-top: 15px; padding: 10px; border-radius: 5px; color: white; font-weight: bold; }
        .success { background-color: #28a745; }
        .error { background-color: #dc3545; }
    </style>
</head>
<body>

    <div class="product-card">
        <h2><?= $nombre_producto ?></h2>

        <div class="product-image-container">
            <img 
                src="<?= $ruta_imagen_producto ?>" 
                alt="Imagen de <?= $nombre_producto ?>"
                class="product-image"
            >
        </div>
        <p class="price">$<?= number_format($precio) ?> ARS</p>

        <p class="stock">
            Cantidad Disponible: 
            <strong><?= $stock_disponible ?></strong> 
            <?= ($stock_disponible <= 5 && $stock_disponible > 0) ? '(¡Stock Bajo!)' : ($stock_disponible == 0 ? '(Agotado)' : '') ?>
        </p>

        <form method="POST">
            <button type="submit" name="comprar" <?= ($stock_disponible <= 0) ? 'disabled' : '' ?>>
                Comprar Ahora
            </button>
        </form>

        <?php if (isset($mensaje)): ?>
            <div class="mensaje error"><?= $mensaje ?></div>
        <?php elseif (isset($_GET['success'])): ?>
            <div class="mensaje success">¡Compra realizada con éxito! Stock actualizado.</div>
        <?php endif; ?>
        
        <p style="margin-top: 20px;"><a href="../tienda_dt.php">Volver</a></p>
    </div>

</body>
</html>