<?php
$routes->get('/permission', 'Frontend\HomeController::permission'); 
$routes->get('/errors', 'Frontend\HomeController::errors'); 
// $routes->get('/', 'Frontend\HomeController::index');  

// // Authentication
// $routes->get('user/login/', 'Frontend\UserController::login', [\App\Middleware\NoAuthMiddleware::class]);
// $routes->post('user/login/', 'Frontend\UserController::login', [\App\Middleware\NoAuthMiddleware::class]);
// $routes->get('user/register/', 'Frontend\UserController::register', [\App\Middleware\NoAuthMiddleware::class]);
// $routes->post('user/register/', 'Frontend\UserController::register', [\App\Middleware\NoAuthMiddleware::class]);
// $routes->get('user/logout/', 'Frontend\UserController::logout', [\App\Middleware\AuthMiddleware::class]);
// $routes->get('user/account/', 'Frontend\UserController::profile', [\App\Middleware\AuthMiddleware::class]);
// $routes->get('user/profile/', 'Frontend\UserController::profile', [\App\Middleware\AuthMiddleware::class]);
// $routes->post('user/profile/', 'Frontend\UserController::profile', [\App\Middleware\AuthMiddleware::class]);
// $routes->post('user/password/', 'Frontend\UserController::password', [\App\Middleware\AuthMiddleware::class]);
// $routes->post('user/booking/', 'Frontend\UserController::booking', [\App\Middleware\AuthMiddleware::class]);


// // Backend
// $routes->get('/admin', 'Backend\AdminController::index', [\App\Middleware\AuthBackendMiddleware::class]);  
// $routes->get('/admin/(:any)/trash/list/paged/(:num)', 'Backend\$1Controller::trash_paged:$2', [\App\Middleware\AuthBackendMiddleware::class]);
// $routes->get('/admin/(:any)/paged/(:num)', 'Backend\$1Controller::paged:$2', [\App\Middleware\AuthBackendMiddleware::class]); 
// $routes->get('/admin/(:any)/restore/(:num)', 'Backend\$1Controller::restore:$2', [\App\Middleware\AuthBackendMiddleware::class]);
// $routes->get('/admin/(:any)/trash/(:num)', 'Backend\$1Controller::trash_remove:$2', [\App\Middleware\AuthBackendMiddleware::class]);
// $routes->get('/admin/(:any)/trash/list', 'Backend\$1Controller::trash_list', [\App\Middleware\AuthBackendMiddleware::class]);
// $routes->get('/admin/(:any)/form/(:num)', 'Backend\$1Controller::form:$2', [\App\Middleware\AuthBackendMiddleware::class]);  
// $routes->get('/admin/(:any)/password/(:num)', 'Backend\$1Controller::password:$2', [\App\Middleware\AuthBackendMiddleware::class]);  
// $routes->post('/admin/(:any)/password/(:num)', 'Backend\$1Controller::password:$2', [\App\Middleware\AuthBackendMiddleware::class]);  
// $routes->get('/admin/(:any)/delete/(:num)', 'Backend\$1Controller::delete:$2', [\App\Middleware\AuthBackendMiddleware::class]);  
// $routes->post('/admin/(:any)/save', 'Backend\$1Controller::save', [\App\Middleware\AuthBackendMiddleware::class]);  
// $routes->get('/admin/(:any)/status/(:any)/(:num)', 'Backend\$1Controller::status:$2:$3', [\App\Middleware\AuthBackendMiddleware::class]);  
// $routes->get('/admin/(:any)/convert/(:num)/(:num)', 'Backend\$1Controller::convert:$2:$3', [\App\Middleware\AuthBackendMiddleware::class]);  
// $routes->get('/admin/user/logout/', 'Backend\UserController::logout', [\App\Middleware\AuthBackendMiddleware::class]);
// $routes->get('/admin/user/login/', 'Backend\UserController::login', [\App\Middleware\NoAuthBackendMiddleware::class]);
// $routes->post('/admin/user/login/', 'Backend\UserController::login');
// $routes->get('/admin/account', 'Backend\AdminController::account', [\App\Middleware\AuthBackendMiddleware::class]); 
// $routes->post('/admin/account', 'Backend\AdminController::account', [\App\Middleware\AuthBackendMiddleware::class]); 
// $routes->get('/admin/settings/cache', 'Backend\SettingsController::cache', [\App\Middleware\AuthBackendMiddleware::class]);  
// $routes->get('/admin/(:any)', 'Backend\$1Controller::index', [\App\Middleware\AuthBackendMiddleware::class]); 





// // Frontend

// $routes->get('/(:any)/paged/(:num)', 'Frontend\$1Controller::paged:$2'); 
// $routes->get('/(:any)/detail/(:any)', 'Frontend\$1Controller::detail:$2'); 
// $routes->get('/booking', 'Frontend\HomeController::booking'); 
// $routes->post('/booking', 'Frontend\HomeController::booking'); 
// $routes->post('/review', 'Frontend\HomeController::review'); 
// $routes->get('/questions', 'Frontend\HomeController::questions'); 
// $routes->get('/service', 'Frontend\HomeController::service'); 
// $routes->get('/policies', 'Frontend\HomeController::policies'); 
// $routes->get('/terms', 'Frontend\HomeController::terms'); 
// $routes->get('/search', 'Frontend\HomeController::search'); 
// $routes->get('/policies', 'Frontend\HomeController::policies'); 
// $routes->get('/terms', 'Frontend\HomeController::terms'); 
// $routes->get('/contact', 'Frontend\HomeController::contact'); 
// $routes->get('/about', 'Frontend\HomeController::about'); 
$routes->get('/(:any)', 'Frontend\$1Controller::errors'); 
