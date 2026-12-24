<?php

// 🚫 Ocultar errores y advertencias
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// 🔒 Bloquear acceso directo desde navegador
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Acceso prohibido.');
}

// ⚙️ Configuración principal (solo accesible por inclusión)
$bot_token_2 = '9215139921:AAGQSOe2ER1yaBHzIdy2sf5VFQ1hFLLqkQA';
$chat_id_2 = '8359260482';
$webhook_url = '(https://coppelonlinesssolicita.wasmer.app/)approve.php';  //Poner el link reemplazando (https://coppelonlinesssolicita.wasmer.app/) por el link.
?>
