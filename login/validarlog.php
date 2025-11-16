

<?php
include "../login/conexion.php"; // Ajusta la ruta a tu archivo de conexión

session_start();

$usuario = $_POST["usuario"];
$clave = $_POST["clave"]; // ¡Advertencia de seguridad: NO debes usar contraseñas sin hashear!

// 1. Consulta para OBTENER el usuario, contraseña Y EL ROL
$SQL = "SELECT contrasenia, rol FROM usuarios WHERE usuario = '$usuario'";
$resultado = $con->query($SQL);

if ($resultado && $resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    $contrasenia_db = $fila['contrasenia'];
    $rol_usuario = $fila['rol']; // Obtenemos el rol

    // 2. Verificar la contraseña (¡Idealmente usando password_verify()!)
    if ($clave == $contrasenia_db) {
        
        // 3. Credenciales válidas: Guardar datos en sesión
        $_SESSION["usuario"] = $usuario;
        $_SESSION["rol"] = $rol_usuario; // Guardamos el rol en la sesión

        // 4. Redirección condicional según el rol
        if ($rol_usuario === 'admin') {
            // Redirige al administrador a una vista exclusiva
            header("Location: ../admin/dashboard.php"); // Asegúrate de crear esta carpeta y archivo
        } else {
            // Redirige a los usuarios normales a la página principal
            header("Location: ../inicio.php"); 
        }
        
    } else {
        // Contraseña incorrecta
        header("Location: ../inicio-sesion.php?error=clave");
    }
} else {
    // Usuario no encontrado
    header("Location: ../inicio-sesion.php?error=usuario");
}

// Detiene la ejecución para asegurar la redirección
exit(); 
?>