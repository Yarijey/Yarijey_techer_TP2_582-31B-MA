<?php

require_once __DIR__ .'/../vendor/autoload.php';
require_once __DIR__ .'/../config/config.php';
require_once __DIR__ .'/../app/routes/Route.php';
require_once __DIR__ .'/../app/routes/web.php';


Route::dispatch();