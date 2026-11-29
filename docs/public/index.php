<?php
/*
|--------------------------------------------------------------------------
| Project root
|--------------------------------------------------------------------------
|
| Same layout locally and on the server: docs/public -> ../.. is the
| repository root (public_html on Hostinger, where vendor/ lives).
|
*/
$root = dirname(__DIR__, 2);

/*
|--------------------------------------------------------------------------
| Composer Autoload
|--------------------------------------------------------------------------
*/
require $root . '/vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Bootstrap
|--------------------------------------------------------------------------
|
| Defines PROJECT_ROOT, creates the Flight instance and loads the
| config, services and routes files.
|
*/
require $root . '/docs/app/bootstrap.php';