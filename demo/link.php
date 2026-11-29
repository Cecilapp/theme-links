<?php
// Links the repository as `demo/themes/links`, so the demo site uses the theme under development,
// and the Font Awesome theme (installed with `composer install`) as `demo/themes/fontawesome`.
$root = dirname(__DIR__);
$themes = __DIR__ . DIRECTORY_SEPARATOR . 'themes';
$links = [
    'links'       => [$root, '../..'],
    'fontawesome' => [$root . DIRECTORY_SEPARATOR . 'themes' . DIRECTORY_SEPARATOR . 'fontawesome', '../../themes/fontawesome'],
];
@mkdir($themes, 0777, true);
$status = 0;
foreach ($links as $name => [$target, $relative]) {
    $link = $themes . DIRECTORY_SEPARATOR . $name;
    if (file_exists($link)) {
        echo "Link already exists: $link\n";
        continue;
    }
    if (!is_dir($target)) {
        echo "Missing $target (run `composer install` first)\n";
        $status = 1;
        continue;
    }
    if (PHP_OS_FAMILY === 'Windows') {
        exec(sprintf('mklink /J %s %s', escapeshellarg($link), escapeshellarg($target)), $output, $code);
    } else {
        $code = symlink($relative, $link) ? 0 : 1;
    }
    echo $code === 0 ? "Linked $link -> $target\n" : "Unable to create $link\n";
    $status = $status ?: $code;
}
exit($status);
