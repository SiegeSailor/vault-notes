<?php
    $dsn = 'mysql:host=localhost;dbname=cs602db';
    $username = 'cs602_user';
    $password = 'REDACTED_COURSE_DB_PASSWORD';

    try {
        $db = new PDO($dsn, $username, $password);
    } catch (PDOException $e) {
        $error_message = $e->getMessage();
        include('../errors/database_error.php');
        exit();
    }
?>