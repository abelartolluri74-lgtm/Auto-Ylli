<?php
declare(strict_types=1);



if (session_status() !== PHP_SESSION_ACTIVE) {
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
}



function env_value(string $key, string $fallback): string {
    $value = getenv($key);
    return $value === false || $value === '' ? $fallback : $value;
}

define('DB_HOST', env_value('DB_HOST', 'db.fr-roub1.bengt.wasmernet.com'));
define('DB_PORT', env_value('DB_PORT', '20184'));
define('DB_NAME', env_value('DB_NAME', 'db_530a8a4e'));
define('DB_USER', env_value('DB_USER', 'user_d074e7db'));
define('DB_PASS', env_value('DB_PASS', 'pw_NneJSHWCOGs4LzKyI6WepdfvV9xBzNmC'));
const APP_NAME = 'Auto-Ylli';



function db(): PDO {
static $pdo;
if (!$pdo) {
try {

$pdo = new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
PDO::ATTR_EMULATE_PREPARES => false,
PDO::ATTR_TIMEOUT => 5,
]);

} catch (PDOException $exception) {

// First visit on a fresh Laragon setup: send the user through the installer.

$mysqlError = (int)($exception->errorInfo[1] ?? 0);

if (($exception->getCode() === '1049' || $mysqlError === 1049) && basename($_SERVER['PHP_SELF'] ?? '') !== 'install.php') {
// Create the empty schema as well, so the installer can continue on first run.
$server = new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';charset=utf8mb4', DB_USER, DB_PASS, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$server->exec('CREATE DATABASE IF NOT EXISTS `'.DB_NAME.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
header('Location: install.php');
exit;

}

error_log('Database connection failed: '.$exception->getMessage());
if (!headers_sent()) {
    http_response_code(503);
}
exit('Shërbimi i bazës së të dhënave nuk është i disponueshëm. Kontaktoni administratorin.');

}

}

return $pdo;

}

function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function user(): ?array { return $_SESSION['user'] ?? null; }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function verify_csrf(): void {
if (!hash_equals(csrf(), (string)($_POST['_csrf'] ?? ''))) { http_response_code(403); exit('Kërkesa nuk është e vlefshme. Rifresko faqen dhe provo përsëri.'); }

}

function flash(string $message, string $type='success'): void { $_SESSION['flash'] = ['message'=>$message, 'type'=>$type]; }
function redirect(string $url): never { header('Location: '.$url); exit; }
function require_login(): void { if (!user()) redirect('login.php'); }
function require_admin(): void { require_login(); if (user()['role'] !== 'admin') { http_response_code(403); exit('Nuk keni leje për këtë faqe.'); } }
function money(float|string $amount): string { return number_format((float)$amount, 0, ',', '.').' €'; }
function car_color_info(array $car): array {

$presets = [

'white' => ['label'=>'White','hex'=>'#f0f1ed'],
'blue' => ['label'=>'Blue','hex'=>'#315b8e'],
'black' => ['label'=>'Black','hex'=>'#202226'],
'red' => ['label'=>'Red','hex'=>'#a92d33'],
'yellow' => ['label'=>'Yellow','hex'=>'#d2aa35'],
'silver' => ['label'=>'Silver','hex'=>'#9ca3a8'],
];

$model = strtolower((string)($car['model'] ?? ''));

$fallback = match (true) {

str_contains($model, 'c-class') => 'white',
str_contains($model, 'e-class') => 'black',
str_contains($model, 'glc') => 'blue',
str_contains($model, '320d') => 'white',
str_contains($model, 'x5') => 'black',
str_contains($model, '520d') => 'blue',
str_contains($model, 'a6') => 'black',
str_contains($model, 'q5') => 'white',
str_contains($model, 'a4') => 'red',
str_contains($model, 'golf') => 'red',
str_contains($model, 'octavia') => 'white',
str_contains($model, 'tiguan') => 'yellow',
default => 'silver',
};

$key = strtolower(trim((string)($car['color'] ?? $fallback)));
return $presets[$key] ?? $presets[$fallback];
}

function car_photo_url(array $car): string {
$photos = [

'C-Class 220d' => 'https://images10.gaadi.com/usedcar_image/4754593/original/processed_11d4f01f-c9d3-482b-a5ab-6fad202b7e10.jpg?imwidth=1200',
'E-Class 220d' => 'https://imgd-ct.aeplcdn.com/640X480/vimages/202604/4496580_54130_2_1775922095136.jpg?q=85',
'GLC 300' => 'https://imgd-ct.aeplcdn.com/1056x660/n/cw/ec/43718/glc-exterior-left-front-three-quarter.jpeg?q=85',
'320d M Sport' => 'https://mediapool.bmwgroup.com/cache/P9/201812/P90332808/P90332808-the-all-new-bmw-320d-model-sport-line-mineral-white-metallic-rim-18-styling-780-12-2018-1199px.jpg',
'X5 xDrive30d' => 'https://www.platinumautohaus.com/imagetag/14491/8/l/Used-2022-BMW-X5-sDrive40i.jpg',
'520d Luxury' => 'https://d2s8i866417m9.cloudfront.net/photo/40657036/photo/medium-3b33a217ea3a5f87495c36ec9d84243b.jpg',
'A6 40 TDI' => 'https://images.carandbike.com/car-images/colors/audi/a6/audi-a6-mythos-black.jpg?v=1685533919',
'Q5 40 TDI quattro' => 'https://www.audi.jp/q5_debut/assets/images/img_gallery-06-sp.jpg',
'A4 35 TDI' => 'https://wallpapers4screen.com/Uploads/18-4-2016/29973/sedans-2016-audi-a4-quattro-red-audi.jpg',
'Golf 8 2.0 TDI' => 'https://rentacar-prishtina.com/images/images/46862.jpeg',
'Octavia 2.0 TDI' => 'https://images10.gaadi.com/usedcar_image/5205041/original/processed_79ff6e57-0231-4847-9f34-f96763bfdb7c.jpg',
'Tiguan 2.0 TDI' => 'https://strapi.yolcu360.com/volkswagen_tiguan_7eb1e44f34.webp',
];

$model = (string)($car['model'] ?? '');

return $photos[$model] ?? (string)($car['image_url'] ?? '');

}
