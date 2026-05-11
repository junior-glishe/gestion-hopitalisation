<?php
session_start();

require __DIR__ . '/config/config.php';
require __DIR__ . '/core/Database.php';
require __DIR__ . '/core/Model.php';
require __DIR__ . '/core/View.php';
require __DIR__ . '/core/Controller.php';
require __DIR__ . '/core/Router.php';
require_once __DIR__ . '/app/helpers.php';

Router::dispatch($_GET['p'] ?? 'accueil/index');
