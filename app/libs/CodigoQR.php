<?php
spl_autoload_register(function ($class) {
    $prefijos = [
        'chillerlan\\QRCode\\' => APP_PATH . '/libs/chillerlan-qrcode/',
        'chillerlan\\Settings\\' => APP_PATH . '/libs/chillerlan-settings/',
    ];
    foreach ($prefijos as $prefijo => $dir) {
        if (str_starts_with($class, $prefijo)) {
            $archivo = $dir . str_replace('\\', '/', substr($class, strlen($prefijo))) . '.php';
            if (is_file($archivo)) {
                require $archivo;
            }
            return;
        }
    }
});

function generar_qr_svg($texto) {
    $qr = new chillerlan\QRCode\QRCode();
    return $qr->render($texto);
}
