<?php
session_start();
require_once 'db_config.php';

header('Content-Type: application/json');
$response = ['success' => false, 'message' => 'Solicitud incorrecta.'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $response['message'] = 'Email y contraseña son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Formato de email no válido.';
    } else {
        $sql = "SELECT id, nombre, apellidos, email, password_hash FROM usuarios WHERE email = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password_hash'])) {
                    $_SESSION['loggedin'] = true;
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nombre'] = $user['nombre'];
                    $_SESSION['user_email'] = $user['email'];

                    $response['success'] = true;
                    $response['message'] = 'Inicio de sesión exitoso.';
                    $response['nombre'] = $user['nombre'];
                    // $response['redirect'] = 'dashboard.php'; // Opcional, puedes manejar la redirección en JS
                } else {
                    $response['message'] = 'Contraseña o email incorrectos.';
                }
            } else {
                $response['message'] = 'Contraseña o email incorrectos.';
            }
            $stmt->close();
        } else {
            $response['message'] = 'Error al preparar la consulta.';
        }
    }
} else {
    $response['message'] = 'Método de solicitud no permitido.';
}

$mysqli->close();
echo json_encode($response);
?>