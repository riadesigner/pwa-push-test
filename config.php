<?php
require_once 'vendor/autoload.php';

#[AllowDynamicProperties]
class glb_object{};
$CFG = new glb_object();

$CFG->dirroot = $_ENV['WORKDIR']."/";
$CFG->log_path = "logs/";
$CFG->log_menu_file = "test.log";


?>