<?php /* ------------------------- */

  if(isset($_GET['v']) && ($_GET['v'] == 1 || $_GET['v'] == 2)) {
    setcookie("v",$_GET['v'],time()+24*60*60*365,"/","");
    $_COOKIE['v']			= $_GET['v'];
  }

  if($_COOKIE['v'] == '2')
    include("index-v2.php");
  else
    include("index-v1.php");

/* ------------------------- */ ?>