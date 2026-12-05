<?php

echo 'PHP VERSION: ' . PHP_VERSION . '<br>';
echo 'SAPI: ' . PHP_SAPI . '<br>';
echo 'str_contains exists: ' . (function_exists('str_contains') ? 'YES' : 'NO');