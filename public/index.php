<?php
ob_start();

require_once dirname(__DIR__) . '/bootstrap.php';

$app = new Core\App();
$app->run();