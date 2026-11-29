<?php

declare(strict_types=1);

/*
 * Front controller: todas las peticiones entran por aquí (.htaccess).
 *
 *   GET  /         Landing pública
 *   GET  /login    Formulario de acceso
 *   POST /login    Procesa el acceso
 *   GET  /home     Página privada (requiere sesión)
 *   POST /logout   Cierra la sesión
 *   GET  /health   Comprobación de estado (app + BD) para monitorización
 */

require dirname(__DIR__) . '/src/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path   = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';

// Todo POST debe llevar token CSRF válido
if ($method === 'POST' && !Csrf::verify($_POST['_csrf'] ?? null)) {
    http_response_code(419);
    flash('error', 'La sesión ha caducado. Vuelve a intentarlo.');
    redirect($path === '/logout' ? '/' : $path);
}

try {
    switch ("$method $path") {
        case 'GET /':
            view('landing', ['title' => APP_NAME . ' · Organiza el trabajo de tu equipo', 'bodyClass' => 'page-landing']);
            break;

        case 'GET /login':
            if (Auth::check()) {
                redirect('/home');
            }
            $data = ['title' => 'Iniciar sesión · ' . APP_NAME, 'bodyClass' => 'page-auth',
                     'error' => flash('error'), 'success' => flash('success'), 'email' => old('email')];
            clear_old();
            view('login', $data);
            break;

        case 'POST /login':
            $email    = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
                old('', ['email' => $email]);
                flash('error', 'Introduce un email válido y tu contraseña.');
                redirect('/login');
            }

            $result = Auth::attempt($email, $password);

            if ($result === 'ok') {
                clear_old();
                redirect('/home');
            }

            old('', ['email' => $email]);
            flash('error', $result === 'throttled'
                ? 'Demasiados intentos fallidos. Espera 15 minutos e inténtalo de nuevo.'
                : 'Email o contraseña incorrectos.');
            redirect('/login');

        case 'GET /home':
            if (!Auth::check()) {
                flash('error', 'Inicia sesión para continuar.');
                redirect('/login');
            }
            view('home', ['title' => 'Inicio · ' . APP_NAME, 'bodyClass' => 'page-app', 'user' => Auth::user()], 'layout_app');
            break;

        case 'POST /logout':
            Auth::logout();
            session_start();
            flash('success', 'Has cerrado sesión correctamente.');
            redirect('/login');

        case 'GET /health':
            Database::connection()->query('SELECT 1');
            header('Content-Type: application/json');
            echo json_encode(['status' => 'ok']);
            break;

        default:
            http_response_code(404);
            view('404', ['title' => 'Página no encontrada · ' . APP_NAME, 'bodyClass' => 'page-auth']);
    }
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    if ($path === '/health') {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error']);
        exit;
    }
    if (IS_PRODUCTION) {
        echo 'Se ha producido un error. Inténtalo más tarde.';
    } else {
        echo '<pre>' . e((string) $e) . '</pre>';
    }
}
