<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Page d'accueil : la carte avec le pingouin
$routes->get('/', 'Musee::village');

// Le musée
$routes->get('musee', 'Musee::index');


// La mine
$routes->get('mine', 'Mine::index');
$routes->get('demineur/tableau', 'Demineur::init_matrice');
$routes->get('demineur', 'Demineur::index');
$routes->post('demineur/evenement', 'Demineur::enregistrerEvenement');

// API JSON des œuvres (si la carte ou le JS en a besoin)
$routes->get('api/oeuvres', 'Musee::api');

$routes->get('brickbreaker', 'Brickbreaker::index');
$routes->post('brickbreaker/creer', 'Brickbreaker::creer');
$routes->post('brickbreaker/jouer', 'Brickbreaker::jouer');

$routes->get('/casino', 'Casino::casino');