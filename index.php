<?php
require 'vendor/autoload.php';
require 'app/controllers/employee_controller.php';

use Jenssegers\Blade\Blade;

// Path to views and cache
$blade = new Blade('app/views', 'cache');

// Get data from controller
$data = handleEmployeeRequest();

// Render the view with data
echo $blade->render($data['view'], $data);