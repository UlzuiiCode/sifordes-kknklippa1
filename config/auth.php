<?php
/**
 * SI KLIPPA — Authentication & Session Manager (Serverless / Vercel Friendly)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('AUTH_SECRET_KEY', 'siklippa_secret_auth_key_2026_desabandarklippa_9su8936LyQmPSpOMljp5');

// Decode HMAC signed cookie if session not populated in serverless container
if (!isset($_SESSION['admin_id']) && !empty($_COOKIE['siklippa_auth'])) {
    $parts = explode('.', $_COOKIE['siklippa_auth'], 2);
    if (count($parts) === 2) {
        list($payloadB64, $signature) = $parts;
        $expectedSig = hash_hmac('sha256', $payloadB64, AUTH_SECRET_KEY);
        if (hash_equals($expectedSig, $signature)) {
            $json = base64_decode($payloadB64);
            $data = json_decode($json, true);
            if ($data && isset($data['admin_id'], $data['admin_user'], $data['exp'])) {
                if ($data['exp'] > time()) {
                    $_SESSION['admin_id']   = $data['admin_id'];
                    $_SESSION['admin_user'] = $data['admin_user'];
                }
            }
        }
    }
}

function setAdminSession($id, $username) {
    $_SESSION['admin_id']   = $id;
    $_SESSION['admin_user'] = $username;
    
    // Save HMAC signed cookie for stateless serverless environments (Vercel)
    $payload = [
        'admin_id'   => $id,
        'admin_user' => $username,
        'exp'        => time() + (86400 * 7) // 7 days
    ];
    $payloadB64 = base64_encode(json_encode($payload));
    $sig = hash_hmac('sha256', $payloadB64, AUTH_SECRET_KEY);
    $cookieVal = $payloadB64 . '.' . $sig;
    
    setcookie('siklippa_auth', $cookieVal, [
        'expires'  => time() + (86400 * 7),
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

function clearAdminSession() {
    $_SESSION = [];
    if (isset($_COOKIE['siklippa_auth'])) {
        setcookie('siklippa_auth', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']
        );
    }
    session_destroy();
}
