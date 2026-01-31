<?php
require_once './init/init.php';
include './includes/header.inc.php';
include './includes/navbar.inc.php';

// echo $__GET['page'];
//Exam
$available_pages = ['login', 'register'];

if (isset($_GET['page'])) {  
    $page = $_GET['page'];
    if (in_array($page, $available_pages)) {
        include './pages/' . $page . '.php';
    } else {
        echo '<h1>404 Page Not Found</h1>';
    }

    
    
} else {
    echo '<h1>Home Page</h1>';
}
//end exam
include './includes/footer.inc.php';
?>