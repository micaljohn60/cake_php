<?php
use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {

        // Homepage
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);
        $builder->connect('/pages/*', 'Pages::display');

        // Login & Signup routes
        $builder->connect('/login', ['controller' => 'Users', 'action' => 'login']);
        $builder->connect('/signup', ['controller' => 'Users', 'action' => 'signup']);

        // Fallbacks for all other controllers/actions
        $builder->fallbacks();
    });
};
