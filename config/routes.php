<?php

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->prefix('Admin', ['path' => '/admin'], function (RouteBuilder $routes): void {

        // CakeStart admin controllers
        $routes->connect('/{controller}', [
            'plugin' => 'CakeStart',
            'action' => 'index',
        ])->setPatterns([
            'controller' => 'sections|layouts|section-cells|users|dashboard|roles|permissions|tools',
        ]);

        $routes->connect('/{controller}/{action}/*', [
            'plugin' => 'CakeStart',
        ])->setPatterns([
            'controller' => 'sections|layouts|section-cells|users|dashboard|roles|permissions|tools',
        ]);

        // All other admin controllers belong to the application.
        $routes->fallbacks();
    });

    $routes->scope('/', function (RouteBuilder $builder): void {
        $builder->loadPlugin('CakeStart');
        $builder->fallbacks();
    });
};
