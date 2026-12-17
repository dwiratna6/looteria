<?php
if(!function_exists('csrf_token')){
    function csrf_token(){
        if(!isset($_SESSION['csrf'])){
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['csrf'];
    }
}

if(!function_exists('csrf_valid')){
    function csrf_valid($token){
        return isset($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
    }
}

if(!function_exists('csrf_sisipkan')){
    function csrf_sisipkan($html){
        if(!isset($_SESSION['csrf'])){
            return $html;
        }
        $field = '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
        return preg_replace('/(<form\b[^>]*\bmethod\s*=\s*["\']post["\'][^>]*>)/i', '$1' . $field, $html);
    }
}

?>