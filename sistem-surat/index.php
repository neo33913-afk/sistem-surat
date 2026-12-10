<?php require 'config/database.php';
header('Location: '.BASE.(isset($_SESSION['u'])?'/'.$_SESSION['u']['role'].'/dashboard.php':'/login.php'));
