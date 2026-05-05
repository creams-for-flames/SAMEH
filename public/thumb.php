<?php
header_remove("X-Powered-By");

ini_set('memory_limit', '-1');
define('PATH', __DIR__ . '/');
define('CACHE_PATH', __DIR__ . '/thumb/');
$default_thumb = 'thumb.jpg';
$src = !empty($_GET['src']) ? $_GET['src'] : $default_thumb;
$w = !empty($_GET['w']) ? intval($_GET['w']) : 0;
$h = !empty($_GET['h']) ? intval($_GET['h']) : 0;
if ($src) {
    require '../vendor/autoload.php';
    $file_name = basename($src);
    $file_folder = str_replace($file_name, '', $src);
    $ext = pathinfo($src, PATHINFO_EXTENSION);
    $path = PATH . $src;
    if ($w && $h) $save_folder = "{$w}x{$h}";
    else {
        if ($w) $save_folder = "w{$w}";
        elseif ($h) $save_folder = "h{$h}";
    }
    if ($w or $h) {
        $save_folder = CACHE_PATH . "$save_folder/$file_folder";
        if (!file_exists($save_folder))
            @mkdir($save_folder, 0777, true);
        $thumb_path = $save_folder . $file_name;

        if (!file_exists($path))
            $path = $default_thumb;

        $manager = new Intervention\Image\ImageManager(array('driver' => 'gd'));
        $image = $manager->make($path);
        if ($w && $h) {
            $image->fit($w, $h);
        } elseif ($w)
            $image->widen($w);
        elseif ($h)
            $image->heighten($h);
        $image->save($thumb_path);
        $mime = $image->mime();
        $response = $image->encode($ext);
        $image->destroy();

        header('Content-Type: ' . $mime);
        header('Accept-Ranges: bytes');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: max-age=2628000, public');
        header('Expires: ' . gmdate('D, d M Y H:i:s', strtotime('now +10 days')) . ' GMT');
        echo $response;
        exit;
    } else {
        header("HTTP/1.0 404 Not Found");
        readfile(__DIR__ . '/404.html');
        die();
        echo "Not after a die, however.\n";
    }
}
