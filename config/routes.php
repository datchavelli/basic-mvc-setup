<?php

$router = new Framework\Router();

$router->add("/readerjsonendpoint/admin/{controller}/{action}", ["namespace" => "Admin"]);
$router->add("/readerjsonendpoint/{title}/{id:\d+}/{page:\d+}/", ["controller" => "home", "action" => "showPage"]);
// JSON API routes for React frontend
$router->add("/readerjsonendpoint/api/{controller}/{action}", ["namespace" => "API"]);
$router->add("/readerjsonendpoint/api/{controller}", ["namespace" => "API", "action" => "index"]);

//$router->add("",["controller"=>"home","action"=>"index"]);
$router->add("/readerjsonendpoint/{controller}/{action}");

return $router;
