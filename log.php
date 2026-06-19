<?php /* ------------------------- */

  include("_include-config.php");
  if(! check_login()) {
    header("Location: login.php");
    exit;
  }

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

  if($_GET['x'] == "attack") {
    print "  <tr><td class=\"subTitle\"><b>Aanvallen</b></td></tr>\n  <tr><td><table width=100%>";
    $dbres				= mysql_query("SELECT *,DATE_FORMAT(`time`,'%d-%m-%Y %H:%i') AS `attacktime` FROM `[logs]` WHERE `login`='{$data->login}' AND `time` >= '{$data->signup}' AND `area`='attack' ORDER BY `time` DESC LIMIT 0,25");
    while($info = mysql_fetch_object($dbres)) {
      $result				= ($info->code & 0x01 == 1) ? "gewonnen" : "verloren";
      $money				= $info->code >> 1;
      print <<<ENDHTML
    <tr><td class="mainTxt" width=125>{$info->attacktime}</td>
	<td class="mainTxt"><a href="profile.php?x={$info->person}">{$info->person}</a></td>
	<td width=100 class="mainTxt" align="center">\$$money</td>
	<td width=100 class="mainTxt" align="center">$result</td></tr>
ENDHTML;
        }

    print "  </table></td></tr>\n  <tr><td><br></td></tr>\n\n  <tr><td class=\"subTitle\"><b>Verdedigingen</b></td></tr>\n";
    print "  <tr><td><table width=100%>\n";
    $dbres				= mysql_query("SELECT *,DATE_FORMAT(`time`,'%d-%m-%Y %H:%i') AS `attacktime` FROM `[logs]` WHERE `person`='{$data->login}' AND `time` >= '{$data->signup}' AND `area`='attack' ORDER BY `time` DESC LIMIT 0,25");
    while($info = mysql_fetch_object($dbres)) {
      $result				= ($info->code & 0x01 == 1) ? "verloren" : "gewonnen";
      $money				= $info->code >> 1;
      print <<<ENDHTML
      <tr><td class="mainTxt" width=125>{$info->attacktime}</td>
	<td class="mainTxt"><a href="profile.php?x={$info->login}">{$info->login}</a></td>
	<td width=100 class="mainTxt" align="center">\$$money</td>
	<td width=100 class="mainTxt" align="center">$result</td></tr>
ENDHTML;
    }
  }
  else if($_GET['x'] == "donate") {
    print "  <tr><td class=\"subTitle\"><b>Verzonden donaties</b></td></tr>\n  <tr><td><table width=100%>";
    $dbres				= mysql_query("SELECT *,DATE_FORMAT(`time`,'%d-%m-%Y %H:%i') AS `donatetime` FROM `[logs]` WHERE `login`='{$data->login}' AND `time` >= '{$data->signup}' AND `area`='donate' ORDER BY `time` DESC LIMIT 0,25");
    while($info = mysql_fetch_object($dbres)) {
      $money				= $info->code;
      print <<<ENDHTML
    <tr><td class="mainTxt" width=125>{$info->donatetime}</td>
	<td class="mainTxt"><a href="profile.php?x={$info->person}">{$info->person}</a></td>
	<td width=100 class="mainTxt" align="center">\$$money</td></tr>
ENDHTML;
    }

    print "  </table></td></tr>\n  <tr><td><br></td></tr>\n\n  <tr><td class=\"subTitle\"><b>Ontvangen donaties</b></td></tr>\n";
    print "  <tr><td><table width=100%>\n";
    $dbres				= mysql_query("SELECT *,DATE_FORMAT(`time`,'%d-%m-%Y %H:%i') AS `donatetime` FROM `[logs]` WHERE `person`='{$data->login}' AND `time` >= '{$data->signup}' AND `area`='donate' ORDER BY `time` DESC LIMIT 0,25");
    while($info = mysql_fetch_object($dbres)) {
      $money				= $info->code;
      print <<<ENDHTML
      <tr><td class="mainTxt" width=125>{$info->donatetime}</td>
	<td class="mainTxt"><a href="profile.php?x={$info->login}">{$info->login}</a></td>
	<td width=100 class="mainTxt" align="center">\$$money</td></tr>
ENDHTML;
    }
  }
  else if($_GET['x'] == "click") {
    print "  <tr><td class=\"subTitle\" style=\"letter-spacing: normal;\" width=125><b>Datum</b></td>  <td class=\"subTitle\" style=\"letter-spacing: normal;\"><b>Nickname</b></td>  <td class=\"subTitle\" style=\"letter-spacing: normal;\" width=100><b>Nummer</b></td></tr>\n";
    $dbres				= mysql_query("SELECT *,DATE_FORMAT(`time`,'%d-%m-%Y %H:%i') AS `clicktime` FROM `[logs]` WHERE `person`='{$data->login}' AND `time` >= '{$data->signup}' AND `area`='click' ORDER BY `login`");
    while($info = mysql_fetch_object($dbres)) {
      print <<<ENDHTML
  <tr><td class="mainTxt" width=125>{$info->clicktime}</td>
	<td class="mainTxt"><a href="profile.php?x={$info->login}">{$info->login}</a></td>
	<td class="mainTxt" width=100 align="center">{$info->code}</td></tr>
ENDHTML;
    }
  }
  else {
    print <<<ENDHTML
  <tr><td class="subTitle"><b>Logs</b></td></tr>
  <tr><td class="mainTxt">
	- <a href="log.php?x=attack">Attack log</a><br>
	- <a href="log.php?x=donate">Donatie log</a><br>
	- <a href="log.php?x=click">Kliks log</a>
  </td></tr>
ENDHTML;
  }

/* ------------------------- */ ?>
</table>

</body>


</html>