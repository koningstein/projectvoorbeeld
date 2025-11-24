<?php

require "vendor/autoload.php";

// use Classes
use Smarty\Smarty;

// session starten nadat de classes zijn ingeladen
session_start();

// template opstarten
$template = new Smarty();
$template->setTemplateDir('templates');
$template->setCompileDir('templates_c');

// objecten maken die uit de session komen


$page = $_GET['page'] ?? 'home';
switch ($page) {
    case 'home':
        $template->display('home.tpl');
        break;
    case 'about':
        $template->display('about.tpl');
        break;
    default:

}

// objecten in session zet