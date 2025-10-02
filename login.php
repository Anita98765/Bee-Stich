<?php
// login.php
session_start();
header('Content-Type: text/html; charset=utf-8');

// Incluir la conexión (debe definir $conn como PDO)
include_once 'db.php';

// Asegurarse de que venga por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // opción: redirigir al formulario de login
    header('Location: registro.html');
    exit;
}

// Obtener y sanitizar entradas
$usuario = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

if ($usuario === '' || $password === '') {
    echo "<script>alert('Completa usuario y contraseña'); window.history.back();</script>";
    exit;
}

try {
    // Buscar usuario en tabla cliente
    $sql = "SELECT * FROM cliente WHERE Usuario = :usuario LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':usuario' => $usuario]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // Determinar el nombre del campo de contraseña
        $passFields = ['contraseña', 'contrasena', 'Contrasena', 'password', 'clave'];
        $hashed = null;
        foreach ($passFields as $f) {
            if (array_key_exists($f, $row)) {
                $hashed = $row[$f];
                break;
            }
        }

        if ($hashed !== null) {
            // Verificar si está hasheada
            if (password_verify($password, $hashed)) {
                // Login exitoso
                $_SESSION['user_id'] = $row['IDcliente'] ?? $row['id'] ?? $row['ID'] ?? null;
                $_SESSION['usuario'] = $row['Usuario'] ?? $row['usuario'] ?? $row['email'] ?? $usuario;
                header('Location: index.php');
                exit;
            } else {
                // fallback: contraseña no hasheada
                if ($password === $hashed) {
                    $_SESSION['user_id'] = $row['IDcliente'] ?? $row['id'] ?? null;
                    $_SESSION['usuario'] = $row['Usuario'] ?? $row['usuario'] ?? $row['email'] ?? $usuario;
                    header('Location: index.php');
                    exit;
                } else {
                    echo "<script>alert('Usuario o contraseña incorrectos'); window.history.back();</script>";
                    exit;
                }
            }
        } else {
            echo "<script>alert('Error: No se encontró campo de contraseña en la tabla.'); window.history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('Usuario no encontrado'); window.history.back();</script>";
        exit;
    }
} catch (PDOException $e) {
    // No mostrar detalles sensibles en producción
    echo "<script>alert('Error en el servidor.'); window.history.back();</script>";
    exit;
}
?>
