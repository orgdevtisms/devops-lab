<?php
/**
 * Configuração das câmeras — baseada no mediamtx.yml
 * Mantenha este arquivo FORA do alcance público se possível
 * (ou proteja com .htaccess), pois contém credenciais de leitura.
 */
return [
    // Servidor MediaMTX (rodando no Windows: C:\mediaMTX)
    'mediamtx_host' => '10.200.14.203',   // IP/hostname do servidor MediaMTX visto pelo PHP
    'webrtc_port'   => 8889,          // webrtcAddress: :8889 (webrtcEncryption: false -> http)
    'webrtc_scheme' => 'http',

    // HLS (hls: true, hlsAddress: :8888, hlsEncryption: yes -> https)
    'hls_port'       => 8888,
    'hls_scheme'     => 'https',
    'hls_verify_ssl' => false,   // certificado autoassinado (C:\\mediaMTX\\server.crt) -> false; use true com certificado válido

    // authInternalUsers (permissão "read")
    'user' => 'user01',
    'pass' => 'pref01',

    // paths do yml
    'cameras' => [
        'camera1' => ['titulo' => 'Câmera 01', 'local' => 'Canal 102 • Sub-stream'],
        'camera2' => ['titulo' => 'Câmera 02', 'local' => 'Canal 202 • Sub-stream'],
    ],
];
