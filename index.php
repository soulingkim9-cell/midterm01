<?php
include './includes/header.inc.php';
include './includes/navbar.inc.php';

echo $__GET['page'] ;
include './pages/'.$_GET['page'].'.php';
include './includes/footer.inc.php';
