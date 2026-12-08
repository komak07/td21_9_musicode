<?php 

require 'model/BDDmodel.php';
require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();
//echo var_dump(get_bdd());
if(!isset($_SESSION['connecte']) || !$_SESSION['connecte']){
    require 'views/CatalogueNonConnectee.php';
}
