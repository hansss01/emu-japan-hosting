<?php

require 'bootstrap.php';

$dashboard = new DashboardModel();

echo "<pre>";

print_r($dashboard->hero());

echo "</pre>";