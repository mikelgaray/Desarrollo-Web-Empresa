<?php
require_once 'db_config.php'; // Conexión a la base de datos

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Solicitud incorrecta.'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_registro = $_POST['password_registro'] ?? '';

    // Validaciones básicas del servidor
    if (empty($nombre)) {
        $response['message'] = 'El nombre es obligatorio.';
    } elseif (empty($apellidos)) {
        $response['message'] = 'Los apellidos son obligatorios.';
    } elseif (empty($email)) {
        $response['message'] = 'El email es obligatorio.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'El formato del email no es válido.';
    } elseif (empty($password_registro)) {
        $response['message'] = 'La contraseña es obligatoria.';
    } elseif (strlen($password_registro) < 6) {
        $response['message'] = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        // Verificar si el email ya existe
        $sql_check_email = "SELECT id FROM usuarios WHERE email = ?";
        if ($stmt_check = $mysqli->prepare($sql_check_email)) {
            $stmt_check->bind_param("s", $email);
            $stmt_check->execute();
            $stmt_check->store_result();

            if ($stmt_check->num_rows > 0) {
                $response['message'] = 'Este email ya está registrado.';
            } else {
                // Hashear la contraseña
                $password_hash = password_hash($password_registro, PASSWORD_DEFAULT);

                // Insertar el nuevo usuario con la contraseña hasheada
                $sql_insert_user = "INSERT INTO usuarios (nombre, apellidos, email, password_hash) VALUES (?, ?, ?, ?)";
                if ($stmt_insert = $mysqli->prepare($sql_insert_user)) {
                    $stmt_insert->bind_param("ssss", $nombre, $apellidos, $email, $password_hash);
                    if ($stmt_insert->execute()) {
                        $response['success'] = true;
                        $response['message'] = 'Registro exitoso. Ahora puedes iniciar sesión.';
                    } else {
                        $response['message'] = 'Error al registrar el usuario. Inténtalo de nuevo.';
                    }
                    $stmt_insert->close();
                } else {
                    $response['message'] = 'Error en la preparación de la consulta de inserción.';
                }
            }
            $stmt_check->close();
        } else {
            $response['message'] = 'Error en la preparación de la consulta de verificación de email.';
        }
    }
} else {
    $response['message'] = 'Método de solicitud no permitido.';
}

$mysqli->close();
echo json_encode($response);
?>