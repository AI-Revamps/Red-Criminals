<?php /* ------------------------- */

  include("_include-config.php");

/* ------------------------- */ ?>
<html>


<head>
<title>[( Criminals )]</title>
<link rel="stylesheet" type="text/css" href="<?php echo ($_COOKIE['v'] == 2) ? "css-v2.css" : "css-v1.css"; ?>">

</head>


<body style="background: #AA3C3C; margin: 0px;">
<table width=100%>
  <tr><td class="subTitle" ID="title"><b>Profiel</b></td></tr>
<?php /* ------------------------- */

  if(isset($_GET['x'])) {
    $dbres				= mysql_query("SELECT *,UNIX_TIMESTAMP(`online`) AS `time`,DATE_FORMAT(`online`,'%d-%m-%Y %H:%i') AS `online` FROM `[users]` WHERE `login`='{$_GET['x']}' AND `activated`=1");
    if($data = mysql_fetch_object($dbres)) {
      $online				= ($data->time+60*5 > time()) ? "<b>Nu</b>" : $data->online;
      $type				= Array("","Drugsdealer","Wetenschapper","Politie");
      $type				= $type[$data->type];
      $criminals			= Array("","Junkies","Klonen","Agenten");
      $criminals			= $criminals[$data->type];
      $power				= round(($data->attack+$data->defence)/2+$data->clicks*5);
      $totalattacks			= $data->attwins + $data->attlosses;
      $totaldefends			= $data->defwins + $data->deflosses;

      $clan_name			= preg_replace('/-\[recruit\]/',"",$data->clan);
      $data->info			= preg_replace('/\n/',"<br>\n",$data->info);

      print <<<ENDHTML
  <tr><td class="mainTxt"><i>
{$data->info}
  </i></td></tr>
  <tr><td class="mainTxt">
	<table align="center">
	  <tr><td width=125>Nick:</td>		<td align="right">{$data->login}</td></tr>
	  <tr><td width=125>Clan:</td>		<td align="right"><a href="clan.php?x=$clan_name">{$data->clan}</a></td></tr>
	  <tr><td width=125>Contant:</td>	<td align="right">\${$data->cash}</td></tr>
	  <tr><td width=125>Op de bank:</td>	<td align="right">\${$data->bank}</td></tr>
	  <tr><td width=125>$criminals:</td>	<td align="right">{$data->clicks}</td></tr>
	  <tr><td width=125>Power:</td>		<td align="right">{$power}</td></tr>
	  <tr><td><br></td></tr>
	  <tr><td width=125>Laatst online:</td>	<td align="right">$online</td></tr>
	</table>
  </td></tr>
  <tr><td class="mainTxt">
	<table align="center">
	  <tr><td width=100></td>  <td width=100 align="center"><b>Gewonnen</b></td>  <td width=100 align="center"><b>Verloren</b></td>  <td width=100 align="center"><b>Totaal</b></td></tr>
	  <tr><td width=100><b>Aanvallen</b></td>  <td width=100 align="center">{$data->attwins}</td>  <td width=100 align="center">{$data->attlosses}</td>  <td width=100 align="center">{$totalattacks}</td></tr>
	  <tr><td width=100><b>Verdedigingen</b></td>  <td width=100 align="center">{$data->defwins}</td>  <td width=100 align="center">{$data->deflosses}</td>  <td width=100 align="center">{$totaldefends}</td></tr>
	</table>
  </td></tr>
  <tr><td align="right"><table cellpadding=0 cellspacing=0>
	<tr>
ENDHTML;
      if($data->Mobieltje == 1)
        print "<td class=\"mainTxt\" align=\"center\" width=100><a href=\"message.php?p=new&to={$data->login}\">SMS</a></td>\n	    <td width=5> </td>\n";

      print <<<ENDHTML
	    <td class="mainTxt" align="center" width=100><a href="donate.php?x={$data->login}">Doneer</a></td>
	    <td width=5> </td>
	    <td class="mainTxt" align="center" width=100><a href="attack.php?x={$data->login}">Attack</a></td></tr>
  </table></td></tr>
  <tr><td><br></td></tr>
ENDHTML;

      $dbres				= mysql_query("SELECT `name`,`area`,`url` FROM `[weapons]` WHERE ((`area` >= 1 AND `area` <= 4) OR `area`=4+{$data->type}) ORDER BY `area`,`costs`");
      $lastarea				= 1;
      while($weapon = mysql_fetch_object($dbres)) {
        if($lastarea != $weapon->area)
          print "  <tr><td><hr color=\"#8C1E1E\"></td></tr>\n";
        $num				= $data->{$weapon->name}+0;
        print "  <tr><td class=\"mainTxt\"><table cellpadding=0 cellspacing=0><tr><td width=200 align=\"center\">$name<br><img src=\"images/{$weapon->url}.gif\" height=75 width=100></td>  <td>$num</td></tr></table></td></tr>\n";
        $lastarea			= $weapon->area;
      }
    }
  }

/* ------------------------- */ ?>
</table>

</body>


</html>