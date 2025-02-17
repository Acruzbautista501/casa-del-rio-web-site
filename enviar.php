<?php
if ($_POST['g-recaptcha-response'] == null || !isset($_POST['g-recaptcha-response']) || $_POST['g-recaptcha-response'] == '') {
    echo json_encode([
        'status' => 'error',
        'title' => 'Error',
        'text' => 'Complete el reCAPTCHA para continuar'
    ]);
    return;
} elseif (isset($_POST['nombre']) && isset($_POST['apellidos']) && isset($_POST['telefono']) && isset($_POST['servicio']) && isset($_POST['fecha_estancia']) && isset($_POST['contacto'])) {
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $telefono = trim($_POST['telefono']);
    $servicio = trim($_POST['servicio']);
    $fecha_estancia = trim($_POST['fecha_estancia']);
    $contacto = trim($_POST['contacto']);

    $message = "Nombre: $nombre $apellidos\nTeléfono: $telefono\nServicio: $servicio\nFecha de estancia: $fecha_estancia\nPreferencia de contacto: $contacto";

    $response = $_POST['g-recaptcha-response'];
    $secret = 'TU_SECRET_KEY';
    $url = "https://www.google.com/recaptcha/api/siteverify";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['secret' => $secret, 'response' => $response]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $result = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($result);

    if ($result->success) {
        $to = 'ventas@maspotencia.mx';
        $subject = 'Formulario de contacto';

        if (mail($to, $subject, $message)) {
            echo json_encode([
                'status' => 'success',
                'title' => 'Éxito',
                'text' => 'Formulario enviado con éxito'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'title' => 'Error',
                'text' => 'Ocurrió un error al enviar el formulario'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'title' => 'Error',
            'text' => 'Verificación de reCAPTCHA fallida'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'title' => 'Error',
        'text' => 'Llene todos los campos obligatorios del formulario para continuar'
    ]);
}
?>
