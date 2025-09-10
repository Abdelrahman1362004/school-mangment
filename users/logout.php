<?php
session_start();


session_unset();
session_destroy();

header("Location: /school_mangment/home.php");
        exit();






        ?>