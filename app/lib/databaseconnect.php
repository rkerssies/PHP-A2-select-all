<?php

    $databaseConfig = require 'app/config/database.php';

    $connection = mysqli_connect(
        $databaseConfig['host'],
        $databaseConfig['username'],
        $databaseConfig['password'],
        $databaseConfig['database'],
        $databaseConfig['port']
    );