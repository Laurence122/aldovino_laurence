<?php
/**
 * Public index.php - Entry point for web requests
 * 
 * This file handles all incoming requests and bootstraps the LavaLust framework.
 */

// Change directory to the project root and load the main front controller
chdir(dirname(__DIR__));
require 'index.php';
?>
