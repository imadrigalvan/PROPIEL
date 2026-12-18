<?php
// 1. Iniciar la sesión para poder acceder a ella
session_start();

// 2. Eliminar todas las variables de sesión
$_SESSION = array();

// 3. Si se desea destruir la sesión completamente, también se debe borrar la cookie de sesión.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Finalmente, destruir la sesión
session_destroy();

// 5. Redirigir al usuario a la página de login (index.php)
header("Location: index.php");
exit;
?>
