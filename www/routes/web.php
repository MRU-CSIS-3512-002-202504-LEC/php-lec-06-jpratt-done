<?php


$router->add("GET", "/", "home/index.php");

// Dealing with no results from queries.
$router->add("GET", "/demo-01", "demo-01/index.php");
$router->add("GET", "/demo-02", "demo-02/index.php");
$router->add("GET", "/demo-03", "demo-03/index.php");

// CRUD operations.
$router->add("GET", "/demo-04", "demo-04/index.php");
$router->add("POST", "/demo-04", "demo-04/create.php");

$router->add("GET", "/demo-05", "demo-05/index.php");
$router->add("POST", "/demo-05", "demo-05/update.php");

$router->add("GET", "/demo-05a", "demo-05a/index.php");
$router->add("POST", "/demo-05a", "demo-05a/update.php");

$router->add("GET", "/demo-06", "demo-06/index.php");
$router->add("POST", "/demo-06", "demo-06/delete.php");

// Basic validation.
$router->add("GET", "/demo-07", "demo-07/index.php");
$router->add("POST", "/demo-07", "demo-07/create.php");

$router->add("GET", "/demo-07a", "demo-07a/index.php");
$router->add("POST", "/demo-07a", "demo-07a/create.php");
