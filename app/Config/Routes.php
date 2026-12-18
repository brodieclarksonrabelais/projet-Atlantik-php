<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//Visiteur
$routes->get('/', 'Home::index');
$routes->get('accueil', 'Visiteur::accueil');
$routes->get('liaisonparsecteur', 'Visiteur::liaisonParSecteur');
$routes->get('tarifsparliaison/(:alphanum)', 'Visiteur::tarifsParLiaison/$1');
$routes->get('tarifsparliaison', 'Visiteur::tarifsParLiaison');
$routes->match(['get','post'], 'creeruncompte', 'Visiteur::ajouterClient');
$routes->match(['get', 'post'],'seconnecter', 'Visiteur::seConnecter');
$routes->match(['get', 'post'],'sedeconnecter', 'Visiteur::seDeconnecter');
$routes->get('secteurstraversee', 'Visiteur::secteursTraversee');
$routes->match(['get', 'post'], 'horairestraversee/(:alphanum)', 'Visiteur::horairesTraversee/$1');



//Client
$routes->match(['get','post'], 'modifieruncompte', 'Client::modifierClient', ["filter" => "filtreclient"]);
$routes->get('reservationspourunclient/(:alphanum)', 'Client::reservationsPourUnClient/$1', ["filter" => "filtreclient"]);
$routes->get('reservationspourunclient', 'Client::reservationsPourUnClient', ["filter" => "filtreclient"]);
$routes->match(['get', 'post'], 'reservationtraversee/(:alphanum)', 'Client::reservationTraversee/$1', ["filter" => "filtreclient"]);
$routes->post('login', 'Client::login');

//Api réservations
$routes->get('reservations/new', 'Reservations::new');
$routes->post('reservations', 'Reservations::create');
$routes->get('reservations', 'Reservations::index');
$routes->get('reservations/(:segment)', 'Reservations::show/$1');
$routes->get('reservations/(:segment)/edit', 'Reservations::edit/$1');
$routes->put('reservations/(:segment)', 'Reservations::update/$1');
$routes->patch('reservations/(:segment)', 'Reservations::update/$1');
$routes->delete('reservations/(:segment)', 'Reservations::delete/$1');