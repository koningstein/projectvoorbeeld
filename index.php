<?php

require "vendor/autoload.php";

// use Classes
use Smarty\Smarty;
use Vboopproject\User;
use Vboopproject\UserList;

// session starten nadat de classes zijn ingeladen
session_start();

// template opstarten
$template = new Smarty();
$template->setTemplateDir('templates');
$template->setCompileDir('templates_c');

// objecten maken die uit de session komen

$userList = $_SESSION['userList'] ?? new UserList();
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        $template->display('home.tpl');
        break;
    case 'about':
        $template->display('about.tpl');
        break;
    case 'registerForm':
        $template->display('registerForm.tpl');
        break;
    case 'register':
        if(!empty($_POST['username']) && !empty($_POST['email'])
            && !empty($_POST['password']) && $_POST['password'] == $_POST['password2']) {
            // user aanmaken
            $user = new User();
            $user->setUser($_POST['username'], $_POST['email'], $_POST['password']);
            // user toevoegen aan lijst
            $userList->addUser($user);

            $template->assign('message', "User {$user->getUsername()} is aangemaakt!");
            $template->display('registered.tpl');
        }else{
            $template->assign('message', 'Niet alle velden ingevuld');
            $template->assign('info', ['username' => $_POST['username'],
                'email' => $_POST['email'],
                'password' => $_POST['password'],
                'password2' => $_POST['password2']
            ]);

            $template->display('registerForm.tpl');
        }
        break;
    default:

}

$_SESSION['userList'] = $userList;

echo "<pre>";
var_dump($_SESSION['userList']);

// objecten in session zet