<?php
require 'vendor/autoload.php';
require 'app/controllers/employee_controller.php';

use Jenssegers\Blade\Blade;

// Initialize Blade (views folder, cache folder)
$blade = new Blade('app/views', 'cache');

$data = handleEmployeeRequest();

echo $blade->render($data['view'], $data);