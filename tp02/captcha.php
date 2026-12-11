<?php
session_start();

if (!function_exists('imagecreatetruecolor')) {
    http_response_code(500);
    exit('Extension GD non activée dans php.ini');
}

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
$code = '';
for ($i = 0; $i < 6; $i++) {
    $code .= $chars[random_int(0, strlen($chars) - 1)];
}
$_SESSION['captcha'] = $code;

$img = imagecreatetruecolor(170, 50);               // <-- création de l'image
$bg = imagecolorallocate($img, 244, 247, 252);
imagefilledrectangle($img, 0, 0, 170, 50, $bg);

for ($i = 0; $i < 6; $i++) {
    $c = imagecolorallocate($img, rand(120, 200), rand(120, 200), rand(120, 200));
    imageline($img, rand(0, 170), rand(0, 50), rand(0, 170), rand(0, 50), $c);
}

$x = 15;
foreach (str_split($code) as $ch) {
    $c = imagecolorallocate($img, rand(20, 70), rand(40, 90), rand(80, 130));
    imagestring($img, 5, $x, rand(12, 28), $ch, $c);
    $x += 24;
}

if (ob_get_length()) { ob_clean(); }
header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate');
imagepng($img);
imagedestroy($img);