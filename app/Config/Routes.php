<?php

namespace Config;

use CodeIgniter\Exceptions\PageNotFoundException;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
//GET
$routes->get('/', 'Home::index');
$routes->get('/home', 'Home::goHome');
$routes->get('/juegounofacil', 'Juegounofacil::index');
$routes->get('/juegounonormal', 'Juegounonormal::index');
$routes->get('/juegounodificil', 'Juegounodificil::index');
$routes->get('/juegodosfacil', 'Juegodosfacil::index');
$routes->get('/juegodosnormal', 'Juegodosnormal::index');
$routes->get('/juegodosdificil', 'Juegodosdificil::index');
$routes->get('/juegotresfacil', 'Juegotresfacil::index');
$routes->get('/juegotresnormal', 'Juegotresnormal::index');
$routes->get('/juegotresdificil', 'Juegotresdificil::index');
$routes->get('/dificultadJuegouno', 'Home::dificultadJuegoUno');
$routes->get('/dificultadJuegodos', 'Home::dificultadJuegoDos');
$routes->get('/dificultadJuegotres', 'Home::dificultadJuegoTres');
$routes->get('/login', 'Login::index');
$routes->get('/registro', 'Register::index');
$routes->get('/admin', 'Admin::index');

//POST

//Login
$routes->post('/login', 'Usuarios::login');
$routes->post('/login-de-usuarios', 'Login::signin');
$routes->get('/logout', 'Login::signout');


//Registro
$routes->post('/registro-de-usuarios', 'Register::guardar');


//Gestion

$routes->post('/administracion-de-juegos', 'Administracion::guardar');

$routes->post('insertarGestion', 'Gestion::insertarGestion', ['filter'=>'authFilter']);
$routes->post('itemsGestion', 'Gestion::getItemsGestion', ['filter'=>'authFilter']);
$routes->post('eliminarGestion', 'Gestion::eliminarGestion', ['filter'=>'authFilter']);
$routes->post('itemsEliminadosGestion', 'Gestion::getItemsEliminadosGestion', ['filter'=>'authFilter']);
$routes->post('editarGestion', 'Gestion::editarGestion', ['filter'=>'authFilter']);
$routes->post('buscarGestion', 'Gestion::buscarGestion', ['filter'=>'authFilter']);
$routes->post('selectPuntuacionGestion', 'Gestion::selectPuntuacionGestion', ['filter'=>'authFilter']);

//Usuarios
$routes->post('insertarUsuarios', 'Usuarios::insertarUsuarios', ['filter'=>'authFilter']);
$routes->post('itemsUsuarios', 'Usuarios::getItemsUsuarios', ['filter'=>'authFilter']);
$routes->post('eliminarUsuarios', 'Usuarios::eliminarUsuarios', ['filter'=>'authFilter']);
$routes->post('itemsEliminadosUsuarios', 'Usuarios::getItemsEliminadosUsuarios', ['filter'=>'authFilter']);
$routes->post('editarUsuarios', 'Usuarios::editarUsuarios', ['filter'=>'authFilter']);
$routes->post('buscarUsuarios', 'Usuarios::buscarUsuarios', ['filter'=>'authFilter']);
$routes->post('selectPuntuacionUsuarios', 'Usuarios::selectUsuarioUsuarios', ['filter'=>'authFilter']);
$routes->post('obtenerUsuario', 'Usuarios::obtenerUsuario');

//Rutas JWT
$routes->resource('api/auth', ['controller' => 'Auth']);
$routes->resource('api/Gestion', ['controller' => 'Gestion']);
$routes->resource('api/Usuarios', ['controller' => 'Usuarios']);

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
