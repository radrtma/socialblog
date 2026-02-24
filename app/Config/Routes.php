<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->get('register', 'Auth::register');
$routes->post('auth/attemptLogin', 'Auth::attemptLogin');
$routes->post('auth/attemptRegister', 'Auth::attemptRegister');
$routes->get('auth/logout', 'Auth::logout');

$routes->get('posts', 'Posts::index');
$routes->get('dashboard', 'Posts::index');
$routes->get('posts/view/(:num)', 'Posts::view/$1');
$routes->get('posts/create', 'Posts::create');
$routes->post('posts/store', 'Posts::store');
$routes->get('posts/edit/(:num)', 'Posts::edit/$1');
$routes->post('posts/update/(:num)', 'Posts::update/$1');
$routes->get('posts/search', 'Posts::search');
$routes->get('profile', 'Members::profile');
$routes->get('members/profile/(:num)', 'Members::profile/$1');
$routes->get('posts/delete/(:num)', 'Posts::delete/$1');
$routes->post('posts/toggleLike', 'Posts::toggleLike');
$routes->post('posts/addComment', 'Posts::addComment');
$routes->post('posts/deleteComment', 'Posts::deleteComment');
$routes->post('posts/toggleComments', 'Posts::toggleComments');
$routes->post('posts/addReply', 'Posts::addReply');
$routes->post('posts/deleteReply', 'Posts::deleteReply');
$routes->post('posts/toggleCommentLike', 'Posts::toggleCommentLike');
