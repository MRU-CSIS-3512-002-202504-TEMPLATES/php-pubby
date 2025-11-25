<?php


$router->add("GET", "/", "home/index.php");

$router->add("GET", "/ex-01", "ex-01/index.php");

$router->add("GET", "/ex-03", "ex-03/index.php");
$router->add("POST", "/ex-03", "ex-03/create.php");
