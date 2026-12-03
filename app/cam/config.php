<?php
/**
 * Configuração das câmeras — baseada no mediamtx.yml
 * Valores sensíveis vêm de VARIÁVEIS DE AMBIENTE (Docker/Portainer/.env),
 * assim nada de senha vai para o GitHub.
 */
$env = static function (string $k, $default) {
    $v = getenv($k);
    return ($v === false || $v === '') ? $default : $v;
};

$cfg = [
    // Servidor MediaMTX (IP/hostname visto pelo container)
    'mediamtx_host' => $env('MEDIAMTX_HOST', '10.200.14.203'),

    // WebRTC (webrtcAddress: :8889, webrtcEncryption: false -> http)
    'webrtc_port'   => (int)$env('MEDIAMTX_WEBRTC_PORT', 8889),
    'webrtc_scheme' => $env('MEDIAMTX_WEBRTC_SCHEME', 'http'),

    // HLS (hlsAddress: :8888, hlsEncryption: yes -> https)
    'hls_port'       => (int)$env('MEDIAMTX_HLS_PORT', 8888),
    'hls_scheme'     => $env('MEDIAMTX_HLS_SCHEME', 'https'),
    'hls_verify_ssl' => filter_var($env('MEDIAMTX_HLS_VERIFY_SSL', 'false'), FILTER_VALIDATE_BOOLEAN),

    // authInternalUsers (permissão "read")
    'user' => $env('MEDIAMTX_USER', 'user01'),
    'pass' => $env('MEDIAMTX_PASS', ''),

    // paths do yml
    'cameras' => [
        'camera1' => ['titulo' => 'Câmera 01', 'local' => 'Canal 102 • Sub-stream'],
        'camera2' => ['titulo' => 'Câmera 02', 'local' => 'Canal 202 • Sub-stream'],
    ],
];

/**
 * Em servidor Apache "puro" (sem variáveis de ambiente), crie um arquivo
 * config.local.php ao lado deste (ele NÃO vai para o GitHub — está no .gitignore):
 *
 *   <?php return ['mediamtx_host' => '192.168.X.X', 'user' => 'user01', 'pass' => 'senha'];
 */
if (is_file(__DIR__ . '/config.local.php')) {
    $cfg = array_replace($cfg, require __DIR__ . '/config.local.php');
}
return $cfg;
