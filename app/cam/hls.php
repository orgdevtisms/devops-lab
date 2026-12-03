<?php
/**
 * Proxy HLS -> MediaMTX (modo de reserva).
 * - Mantém usuário/senha só no servidor.
 * - Evita problemas de certificado autoassinado e de "mixed content" (página http x HLS https).
 * - Reescreve as URLs internas das playlists para passarem por este mesmo proxy.
 */
ini_set('display_errors', '0');
error_reporting(0);
ob_start();

$cfg = require __DIR__ . '/config.php';

$cam = $_GET['cam'] ?? '';
$p   = $_GET['p']   ?? 'index.m3u8';

if (!isset($cfg['cameras'][$cam])) { http_response_code(404); exit('Câmera inválida'); }
if (!preg_match('~^[A-Za-z0-9_\-./]{1,200}$~', $p) || strpos($p, '..') !== false || $p[0] === '/') {
    http_response_code(400); exit('Caminho inválido');
}
$ext = strtolower(pathinfo($p, PATHINFO_EXTENSION));
$types = [
    'm3u8' => 'application/vnd.apple.mpegurl',
    'mp4'  => 'video/mp4',
    'm4s'  => 'video/iso.segment',
    'ts'   => 'video/mp2t',
    'aac'  => 'audio/aac',
];
if (!isset($types[$ext])) { http_response_code(400); exit('Tipo não permitido'); }

$url = sprintf('%s://%s:%d/%s/%s', $cfg['hls_scheme'], $cfg['mediamtx_host'], $cfg['hls_port'], $cam, $p);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_USERPWD        => $cfg['user'] . ':' . $cfg['pass'],
    CURLOPT_HTTPAUTH       => CURLAUTH_BASIC,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 4,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_SSL_VERIFYPEER => (bool)$cfg['hls_verify_ssl'],
    CURLOPT_SSL_VERIFYHOST => $cfg['hls_verify_ssl'] ? 2 : 0,
]);
$body = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE) ?: 502;

if ($body === false || $code >= 400) {
    http_response_code($code >= 400 ? $code : 502);
    exit;
}

/** Resolve uma URI relativa da playlist para o proxy */
$dir = dirname($p);
$map = function (string $uri) use ($cam, $dir): string {
    if (preg_match('~^[a-z][a-z0-9+.-]*:~i', $uri) || $uri === '') return $uri;   // absoluta: não mexe
    $path = explode('?', $uri, 2)[0];
    $full = ($dir === '.' ? '' : $dir . '/') . $path;
    return 'hls.php?cam=' . rawurlencode($cam) . '&p=' . rawurlencode($full);
};

if ($ext === 'm3u8') {
    $out = [];
    foreach (preg_split('/\r?\n/', $body) as $line) {
        if ($line === '') { $out[] = $line; continue; }
        if ($line[0] === '#') {
            $line = preg_replace_callback('/URI="([^"]*)"/', fn($m) => 'URI="' . $map($m[1]) . '"', $line);
        } else {
            $line = $map(trim($line));
        }
        $out[] = $line;
    }
    $body = implode("\n", $out);
    header('Cache-Control: no-store');
} else {
    header('Cache-Control: max-age=10');
}

ob_end_clean();
header('Content-Type: ' . $types[$ext]);
header('Content-Length: ' . strlen($body));
echo $body;
