<?php

    if (empty($_GET['controller'])) {
        $controller = 'home';
    } else {
        $controller = $_GET['controller'];
    }

    $path = 'app/controllers/' . $controller . '.php';
    
    if (!is_file($path)) {
        echo '<h1 style="text-align: center;">
                404 — Pagina niet gevonden
              </h1>';
        die;
    }
