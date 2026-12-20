<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h(?string $variable): string {
    return htmlspecialchars((string)$variable, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function flash(string $type, string $text, ?string $field = null) : void{
    $_SESSION['flash'][] = ['type' => $type, 'text' => $text, 'field' => $field];
}

function take_flash(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}
 
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string{
    if(empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']))
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    return $_SESSION['csrf_token'];
}

function csrf_field() : string {
     return '<input type="hidden" name="csrf_token" value="'.h(csrf_token()).'">';
}

function csrf_token_check() : void {
    if(!in_array(strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'),['POST', 'DELETE'], true)){
       return; 
    }    

    $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
    $session_token = $_SESSION['csrf_token'] ?? '';

    if(!is_string($token)||!is_string($session_token)||
    empty($token)||empty($session_token)||
    !hash_equals($session_token, $token)){
        header('HTTP/1.1 419 Page Expired');
        exit('419 Page Expired');
    }
}
?>