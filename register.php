<?php
// register.php
include_once __DIR__ . '/db.php'; // ruta segura
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro.html'); // o donde esté tu formulario
    exit;
}

/**
 * getPost(...) -> busca varios posibles nombres de campo y devuelve el primero no vacío
 */
function getPost(...$keys) {
    foreach ($keys as $k) {
        if (isset($_POST[$k]) && trim($_POST[$k]) !== '') {
            return trim($_POST[$k]);
        }
    }
    return null;
}

// Recuperar valores (acepta varias variantes de nombre de campo)
$nombres    = getPost('Nombres','nombres');
$apellidos  = getPost('apellidos','Apellidos');
$direccion  = getPost('direccion','Direccion','Dirección');
$telefono   = getPost('telefono','teléfono','Telefono');
$correo     = getPost('email','correo','Correo');
$usuario    = getPost('usuario','Usuario');
$password   = $_POST['password'] ?? $_POST['contraseña'] ?? null;
$metodo_pago= getPost('metodo_pago','Metodo_pago') ?? 'No especificado';

// Validaciones básicas: campos obligatorios
$missing = [];
if (!$nombres)   $missing[] = 'nombres';
if (!$correo)    $missing[] = 'correo';
if (!$usuario)   $missing[] = 'usuario';
if (!$password)  $missing[] = 'contraseña';

if (!empty($missing)) {
    $msg = 'Faltan campos obligatorios: ' . implode(', ', $missing);
    echo "<script>alert('{$msg}'); window.history.back();</script>";
    exit;
}

// Validar formato de email
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Correo inválido'); window.history.back();</script>";
    exit;
}

// Normalizar teléfono (opcional): quitar espacios y no-dígitos
$telefono = $telefono ? preg_replace('/\D+/', '', $telefono) : '';

// Hashear la contraseña
$hash = password_hash($password, PASSWORD_BCRYPT);

// Evitar usuarios duplicados (por usuario o correo)
try {
    $check = $conn->prepare("SELECT IDcliente FROM cliente WHERE Usuario = :usuario OR Correo = :correo LIMIT 1");
    $check->execute([':usuario' => $usuario, ':correo' => $correo]);
    if ($check->fetch()) {
        echo "<script>alert('Ya existe un usuario con ese nombre o correo.'); window.history.back();</script>";
        exit;
    }

    // Insertar en tabla cliente (ajusta columnas si tu tabla tiene nombres distintos)
    $sql = "INSERT INTO cliente (Nombres, Apellidos, Correo, Usuario, Contrasena, Direccion, Telefono, Metodo_pago)
            VALUES (:nombres, :apellidos, :correo, :usuario, :contrasena, :direccion, :telefono, :metodo_pago)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nombres'     => $nombres,
        ':apellidos'   => $apellidos ?? '',
        ':correo'      => $correo,
        ':usuario'     => $usuario,
        ':contrasena'  => $hash,
        ':direccion'   => $direccion ?? '',
        ':telefono'    => $telefono,
        ':metodo_pago' => $metodo_pago
    ]);

    echo "<script>alert('Registro exitoso. Ya puedes iniciar sesión.'); window.location='registro.html';</script>";
    exit;

} catch (PDOException $e) {
    // En desarrollo muestra el error. En producción registra y muestra un mensaje genérico.
    echo "<script>alert('Error en el registro: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
    exit;
}
