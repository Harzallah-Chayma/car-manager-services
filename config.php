<?php
/**
 * Car Manager Services – single front config/router file
 * Uses bracketed namespaces so the first statement is a namespace.
 */

/* ------------------------ GLOBAL (no namespace) ------------------------ */
namespace {
  // Autoload Controllers & Models (prefix-aware)
  spl_autoload_register(function ($class) {
    $class = ltrim($class, '\\');

    // Map top-level namespace prefixes to base folders
    $map = [
      'Controller\\' => __DIR__ . '/Controller/',
      'Model\\'      => __DIR__ . '/Model/',
    ];

    foreach ($map as $prefix => $baseDir) {
      if (strncmp($class, $prefix, strlen($prefix)) === 0) {
        $relative = substr($class, strlen($prefix));
        $relative = str_replace('\\', '/', $relative);
        $file = $baseDir . $relative . '.php';
        if (is_file($file)) {
          require_once $file;
          return;
        }
      }
    }

    // Fallback: PSR-0-ish direct mapping if nothing matched
    $fallback = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    if (is_file($fallback)) {
      require_once $fallback;
    }
  });

  // --- URL helpers (work from any sub folder) ---
function app_base(): string {
  $dir = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
  return ($dir === '/' ? '' : $dir);
}
function url(string $path): string {
  return rtrim(app_base(), '/') . '/' . ltrim($path, '/');
}


  function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
  function view(string $path, array $data = []): void { extract($data, EXTR_SKIP); include __DIR__ . "/View/$path.php"; }
  function redirect(string $path): void { header("Location: $path"); exit; }
  function session_start_safely(): void {
    if (session_status() === PHP_SESSION_NONE) {
      session_name('cms_sid');
      session_start();
    }
  }

  // Config (edit to your DB)
  const APP_NAME = 'Car Manager Services';
  const DB_HOST  = '127.0.0.1';
  const DB_PORT  = 3306;
  const DB_NAME  = 'car_manager';
  const DB_USER  = 'root';
  const DB_PASS  = '';
}

/* ------------------------ CORE (DB) ------------------------ */
namespace Core {
  use PDO;

  final class DB {
    private static ?PDO $pdo = null;
    public static function pdo(): PDO {
      if (!self::$pdo) {
        $dsn = "mysql:host=".\DB_HOST.";port=".\DB_PORT.";dbname=".\DB_NAME.";charset=utf8mb4";
        self::$pdo = new PDO($dsn, \DB_USER, \DB_PASS, [
          PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
      }
      return self::$pdo;
    }
  }
}

/* ------------------------ APP (Router + Auth) ------------------------ */
namespace App {
  final class Router {
    private array $routes = [];
    public function get (string $p,string $a):void{$this->add('GET',$p,$a);}
    public function post(string $p,string $a):void{$this->add('POST',$p,$a);}
    private function add(string $m,string $p,string $a):void{
      $rx = '#^' . preg_replace('#\{([^}/]+)\}#', '(?P<$1>[^/]+)', rtrim($p,'/')) . '/?$#';
      $this->routes[] = compact('m','rx','a');
    }
    public function dispatch(string $method,string $uri):void{
      // raw path
      $path = parse_url($uri, PHP_URL_PATH) ?? '/';

      // Trim application base folder (e.g. /car-manager-services)
      $scriptDir = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
      $base = ($scriptDir === '/' ? '' : $scriptDir);
      if ($base && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base)) ?: '/';
        if ($path[0] !== '/') $path = '/'.$path;
      }

      foreach ($this->routes as $r){
        if ($r['m'] !== $method) continue;
        if (preg_match($r['rx'], $path, $m)) {
          [$c,$meth] = explode('@', $r['a'], 2);
          $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
          $fqcn = "\\Controller\\$c";
          (new $fqcn())->$meth(...array_values($params));
          return;
        }
      }
      http_response_code(404);
      echo '404 Not Found';
    }
  }

  final class Auth {
    public static function start(): void { \session_start_safely(); }
    public static function user(): ?array { self::start(); return $_SESSION['user'] ?? null; }
    public static function login(array $u): void { self::start(); $_SESSION['user'] = $u; }
    public static function logout(): void { self::start(); unset($_SESSION['user']); }
    public static function hasRole(string|array $roles): bool {
      $u = self::user(); if (!$u) return false;
      $roles = (array)$roles; return in_array($u['role'] ?? 'client', $roles, true);
    }
    public static function requireRole(string $role): void {
      if (!self::hasRole($role)) {
        header('Location: ' . url('client/login') . '?next=' . rawurlencode($_SERVER['REQUEST_URI'] ?? '/client')); exit;
      }
    }
    public static function requireAny(array $roles): void {
      if (!self::hasRole($roles)) {
        header('Location: ' . url('client/login') . '?next=' . rawurlencode($_SERVER['REQUEST_URI'] ?? '/client')); exit;
      }
    }
    public static function requireUser(): void {
      if (!self::user()) {
        header('Location: ' . url('client/login') . '?next=' . rawurlencode($_SERVER['REQUEST_URI'] ?? '/client')); exit;
      }
    }
}
}

/* ------------------------ GLOBAL (register routes) ------------------------ */
namespace {
  session_start_safely();
  use App\Router;

  $r = new Router();

  // Client routes
  $r->get ('/',                       'Client\\HomeController@index');
  $r->get ('/client',                 'Client\\HomeController@index');
  $r->get ('/client/services',        'Client\\ServicesController@index');
  $r->get ('/client/booking',         'Client\\BookingController@create');
  $r->post('/client/booking',         'Client\\BookingController@store');
  $r->get ('/client/my-bookings',     'Client\\BookingController@mine');
  $r->get ('/client/login',           'Client\\AuthController@login');
  $r->post('/client/login',           'Client\\AuthController@doLogin');
  $r->post('/client/logout',          'Client\\AuthController@logout');
  // Client auth
$r->get ('/client/login',           'Client\\AuthController@login');
$r->post('/client/login',           'Client\\AuthController@doLogin');
$r->get ('/client/register',        'Client\\AuthController@register');
$r->post('/client/register',        'Client\\AuthController@doRegister');
$r->post('/client/logout',          'Client\\AuthController@logout');
// Optional convenience (plain link logout)
$r->get ('/client/logout',          'Client\\AuthController@logout');
// Booking (controller enforces login)
$r->get ('/client/booking',         'Client\\BookingController@create');
$r->post('/client/booking',         'Client\\BookingController@store');
$r->get ('/client/my-bookings',     'Client\\BookingController@mine');



  // Admin (stub)
  // Admin
$r->get ('/admin',            'Admin\DashboardController@index');
$r->get ('/admin/services',   'Admin\ServicesController@index');
$r->get ('/admin/bookings',   'Admin\BookingsController@index');
$r->get ('/admin/customers',  'Admin\CustomersController@index');
$r->get ('/admin/users',      'Admin\UsersController@index');

  // Admin Services CRUD
$r->get ('/admin/services',                 'Admin\\ServicesController@index');
$r->get ('/admin/services/create',          'Admin\\ServicesController@create');
$r->post('/admin/services',                 'Admin\\ServicesController@store');
$r->get ('/admin/services/{id}/edit',       'Admin\\ServicesController@edit');
$r->post('/admin/services/{id}',            'Admin\\ServicesController@update');
$r->post('/admin/services/{id}/delete',     'Admin\\ServicesController@destroy');

// Admin Users CRUD
$r->get ('/admin/users',                    'Admin\\UsersController@index');
$r->get ('/admin/users/create',             'Admin\\UsersController@create');
$r->post('/admin/users',                    'Admin\\UsersController@store');
$r->get ('/admin/users/{id}/edit',          'Admin\\UsersController@edit');
$r->post('/admin/users/{id}',               'Admin\\UsersController@update');
$r->post('/admin/users/{id}/delete',        'Admin\\UsersController@destroy');

  $r->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
}
