<?php

class AuthMiddleware {
    public static function authenticate() {
        $headers = apache_request_headers();
        
        // Handling case insensitive header keys
        $authHeader = null;
        if (isset($headers['Authorization'])) {
            $authHeader = $headers['Authorization'];
        } elseif (isset($headers['authorization'])) {
            $authHeader = $headers['authorization'];
        }

        if (!$authHeader) {
            Response::json('error', 'Falta token de autenticación', null, 401);
        }

        $parts = explode(" ", $authHeader);
        if (count($parts) < 2 || $parts[0] !== 'Bearer') {
            Response::json('error', 'Formato de token inválido', null, 401);
        }

        $token = $parts[1];
        $payloadStr = base64_decode($token);
        $payload = json_decode($payloadStr);

        if (!$payload || !isset($payload->id)) {
            Response::json('error', 'Token inválido', null, 401);
        }

        return $payload;
    }

    public static function authorizeAdmin() {
        $usuario = self::authenticate();
        if ($usuario->rol !== 'admin') {
            Response::json('error', 'Acceso denegado. Se requiere rol de administrador.', null, 403);
        }
        return $usuario;
    }
}

// polyfill for apache_request_headers if not using apache or fastcgi
if (!function_exists('apache_request_headers')) {
    function apache_request_headers() {
        $arh = array();
        $rx_http = '/\AHTTP_/';
        foreach($_SERVER as $key => $val) {
            if( preg_match($rx_http, $key) ) {
                $arh_key = preg_replace($rx_http, '', $key);
                $rx_matches = array();
                // do some nasty string manipulations to restore the original letter case
                // this should work in most cases
                $rx_matches = explode('_', strtolower($arh_key));
                if( count($rx_matches) > 0 and strlen($arh_key) > 2 ) {
                    foreach($rx_matches as $ak_key => $ak_val) $rx_matches[$ak_key] = ucfirst($ak_val);
                    $arh_key = implode('-', $rx_matches);
                }
                $arh[$arh_key] = $val;
            }
        }
        return( $arh );
    }
}
