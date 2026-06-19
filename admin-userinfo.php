<?php /* ------------------------- */

  $OMNILOG				= 1;
  include("_include-config.php");
  if(! check_login()) {
    header("Location: login.php");
    exit;
  }

  if(! ($data->level & 0x80))
    exit;

  mysql_query("UPDATE `[users]` SET `online`=NOW() WHERE `login`='{$data->login}'");

/* ------------------------- */ ?>
<html>


<head>
<title>[( Criminals )]</title>
<link rel="stylesheet" type="text/css" href="<?php echo ($_COOKIE['v'] == 2) ? "css-v2.css" : "css-v1.css"; ?>">

</head>


<body style="background: #AA3C3C; margin: 0px;">
<table width=100%>
<?php /* ------------------------- */

  if($_GET['p'] == "stats") {
    $dbres				= mysql_query("SELECT `login`,`signup` FROM `[users]` WHERE `login`='{$_GET['x']}'");
    if($x = mysql_fetch_object($dbres)) {
      $login				= $x->login;
      $signup				= $x->signup;
    }
    else {
      $login				= $_GET['x'];
      $signup				= 0;
    }

    $dbres				= mysql_query("SELECT `login`,`person` FROM `[logs]` WHERE `area`='donate' AND `time` >= '$signup' AND (`login`='$login' OR `person`='$login')");
    $users				= Array();
    while($user = mysql_fetch_object($dbres)) {
      if($user->login != $login)
        $users[strtolower($user->login)]	= $user->login;
      if($user->person != $login)
        $users[strtolower($user->person)]	= $user->person;
    }
    ksort($users);

    print "  <tr><td class=\"subTitle\"><b>Admin - User Info</b></td></tr>\n";
    print "  <tr><td class=\"mainTxt\" align=\"center\"><a href=\"javascript://\" onClick=\"window.open('admin.php?p=reset&x=$login','','width=400,height=105,toolbar=no,status=no')\">[R]</a> <a href=\"javascript://\" onClick=\"window.open('admin.php?p=del&x=$login','','width=400,height=105,toolbar=no,status=no')\">[D]</a> <a href=\"profile.php?x=$login\">[P]</a> <b>$login</b></td></tr>\n";
    print "  <tr><td align=\"center\"><table width=100%>\n	<tr><td class=\"mainTxt\" width=100>&nbsp;</td>  <td class=\"mainTxt\">&nbsp;</td>\n	<td class=\"mainTxt\" width=100 align=\"center\"><b>Ontvangen</b></td>\n	<td class=\"mainTxt\" width=100 align=\"center\"><b>Verzonden</b></td></tr>\n";
    $total				= 0;
    foreach($users as $lcuser => $user) {
      $userReceived			= 0;
      $userSend				= 0;

      if(mysql_num_rows(mysql_query("SELECT `id` FROM `[users]` WHERE `login`='$user'")) > 0)
        print "	<tr><td width=100 class=\"mainTxt\"><a href=\"javascript://\" onClick=\"window.open('admin.php?p=reset&x=$user','','width=400,height=105,toolbar=no,status=no')\">[R]</a> <a href=\"javascript://\" onClick=\"window.open('admin.php?p=del&x=$user','','width=400,height=105,toolbar=no,status=no')\">[D]</a> <a href=\"profile.php?x=$user\">[P]</a></td>  <td class=\"mainTxt\"><a href=\"admin.php?p=stats&f=login&x=$user\">$user</a></td>\n";
      else
        print "	<tr><td width=100 class=\"mainTxt\">[R] [D] [P]</td>  <td class=\"mainTxt\"><i>$user</i></td>\n";
      $dbres				= mysql_query("SELECT `code` FROM `[logs]` WHERE `area`='donate' AND `person`='$login' AND `login`='$user' AND `time` >= '$signup'");
      while($amount = mysql_fetch_object($dbres))
        $userReceived			+= $amount->code;
      $totalReceived			+= $userReceived;

      print "	<td width=100 align=\"right\" class=\"mainTxt\">\$$userReceived</td>\n";

      $dbres			= mysql_query("SELECT `code` FROM `[logs]` WHERE `area`='donate' AND `person`='$user' AND `login`='$login' AND `time` >= '$signup'");
      while($amount = mysql_fetch_object($dbres))
        $userSend			+= $amount->code;
      $totalSend			+= $userSend;

      print "	<td width=100 align=\"right\" class=\"mainTxt\">\$$userSend</td>\n";
    }
    print "	<tr><td width=100 class=\"mainTxt\"><b>Totaal</b></td>  <td class=\"mainTxt\">&nbsp;</td>  <td align=\"right\" class=\"mainTxt\">\$$totalReceived</td>  <td align=\"right\" class=\"mainTxt\">\$$totalSend</td></tr>\n\n";
    print "  </table></td></tr>\n  <tr><td><br></td></tr>";
  }

/* ------------------------- */ ?>
</table>

</body>


</html>