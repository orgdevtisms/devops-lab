<?php
/**
 * Proxy de sinalização WHEP (WebRTC) -> MediaMTX.
 * Só repassa o SDP; o vídeo trafega direto do MediaMTX ao navegador (UDP 8189).
 * Assim, usuário/senha ficam só no servidor e não aparecem no HTML/JS.
 */
// Nada além do SDP pode sair na resposta: avisos/deprecations do PHP corrompem o SDP.
ini_set('display_errors', '0');
error_reporting(0);
ob_start();

$cfg = require __DIR__ . '/config.php';

$cam = $_GET['cam'] ?? '';
if (!isset($cfg['cameras'][$cam])) { http_response_code(404); exit('Câmera inválida'); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

$sdp = file_get_contents('php://input');
if (!$sdp || strlen($sdp) > 65536) { http_response_code(400); exit('SDP inválido'); }

$url = sprintf('%s://%s:%d/%s/whep', $cfg['webrtc_scheme'], $cfg['mediamtx_host'], $cfg['webrtc_port'], $cam);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $sdp,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/sdp'],
    CURLOPT_USERPWD        => $cfg['user'] . ':' . $cfg['pass'],
    CURLOPT_HTTPAUTH       => CURLAUTH_BASIC,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 4,
    CURLOPT_TIMEOUT        => 10,
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE) ?: 502;

ob_end_clean();   // descarta qualquer saída acidental (BOM, avisos, espaços)

if ($resp === false || $resp === '') {
    http_response_code($code >= 400 ? $code : 502);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Sem resposta do MediaMTX em ' . $url . ' (HTTP ' . $code . ')');
}

http_response_code($code);
header('Content-Type: application/sdp');
header('Cache-Control: no-store');
echo $resp;
