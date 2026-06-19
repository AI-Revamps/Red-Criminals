<?php /* ------------------------- */

  $OMNILOG				= 1;
  $UPDATE_DB				= 1;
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

  if($_GET['x'] == "horserace") {
    $day				= (date('H') >= 21) ? "morgen" : "vandaag";
    $time				= (date('H') < 16 || $day == "morgen") ? "16:00" : "21:00";

    $dbres				= mysql_query("SELECT `code` FROM `[logs]` WHERE `area`='horserace_winners' ORDER BY `time` DESC LIMIT 0,1");
    $numwinners				= mysql_fetch_object($dbres);
    $numwinners				= $numwinners->code;
    $dbres				= mysql_query("SELECT `code` FROM `[logs]` WHERE `area`='horserace_num' ORDER BY `time` DESC LIMIT 0,1");
    $winner				= mysql_fetch_object($dbres);
    $winner				= $winner->code;
    $dbres				= mysql_query("SELECT `code` FROM `[logs]` WHERE `area`='horserace_jackpot' ORDER BY `time` DESC LIMIT 0,1");
    $amountperwinner			= mysql_fetch_object($dbres);
    $amountperwinner			= ($numwinners > 0) ? floor($amountperwinner->code/$numwinners) : $amountperwinner->code;

    print <<<ENDHTML
  <tr><td class="subTitle"><b>Paardenrace</b></td></tr>
  <tr><td class="mainTxt" align="center">Volgende race: <b>$day om $time uur</b></td></tr>
  <tr><td class="mainTxt" align="center">Winnaar vorige race: <b>paard $winner</b><br>
					 Bedrag per winnaar: <b>\$$amountperwinner</b><br>
					 Aantal winnaars: <b>$numwinners</b></td></tr>
  <tr><td><br></td></tr>
ENDHTML;

    if(isset($_POST['submit'])) {
      $horse				= $_POST['horse'];
      $ticket				= $_POST['ticket'];

      $dbres				= mysql_query("SELECT * FROM `[temp]` WHERE `login`='{$_SESSION['login']}' AND `area`='horserace'");
      $info				= mysql_fetch_object($dbres);
      $prevhorse			= $info->code >> 2;
      $prevticket			= $info->code & 0x0003;

      if($horse != $prevhorse || $ticket != $prevticket) {
        if($prevticket == 0) {
          if($horse < 1 || $horse > 50)
            print "  <tr><td class=\"mainTxt\">Kies een paard</td></tr>\n";
          else if($ticket < 1 || $ticket > 3)
            print "  <tr><td class=\"mainTxt\">Kies een lot</td></tr>\n";
          else if($data->cash < 250*pow(2,$ticket-1))
            print "  <tr><td class=\"mainTxt\">Je hebt niet genoeg geld om dat lot te kopen</td></tr>\n";
          else {
            $data->cash			-= 250*pow(2,$ticket-1);
            mysql_query("UPDATE `[users]` SET `cash`={$data->cash} WHERE `login`='{$_SESSION['login']}'");
            mysql_query("INSERT INTO `[temp]`(login,code,area,time) values('{$data->login}',($horse << 2) | $ticket,'horserace',NOW())");
            print "  <tr><td class=\"mainTxt\">Je hebt een lot gekocht</td></tr>\n";
          }
        }
        else if($prevticket != $ticket && $ticket >= 0 && $ticket <= 3) {
          if($ticket == 0)
            print "  <tr><td class=\"mainTxt\">Je kan je ticket niet verkopen</td></tr>\n";
          else if($ticket < $prevticket)
            print "  <tr><td class=\"mainTxt\">Je kan je niet een goedkoper ticket kopen, alleen een duurdere</td></tr>\n";
          else if($data->cash < 250*pow(2,$ticket-1))
            print "  <tr><td class=\"mainTxt\">Je hebt niet genoeg geld om dit ticket te kopen</td></tr>\n";
          else {
            mysql_query("UPDATE `[users]` SET `cash`=`cash`-". (250*pow(2,$ticket-1)) ." WHERE `login`='{$_SESSION['login']}'");
            mysql_query("UPDATE `[temp]` SET `code`=(($horse << 2) | $ticket) WHERE `login`='{$data->login}' AND `area`='horserace'");
            print "  <tr><td class=\"mainTxt\">Je hebt een duurder lot gekocht</td></tr>\n";
          }
        }
        else if($prevhorse != $horse && $horse >= 1 && $horse <= 50) {
          mysql_query("UPDATE `[temp]` SET `code`=(($horse << 2) | $ticket) WHERE `login`='{$data->login}' AND `area`='horserace'");
          print "  <tr><td class=\"mainTxt\">Je hebt op een ander paard gewed</td></tr>\n";
        }
      }
    }

    $dbres				= mysql_query("SELECT * FROM `[temp]` WHERE `login`='{$_SESSION['login']}' AND `area`='horserace'");
    $info				= mysql_fetch_object($dbres);
    $horse				= $info->code >> 2;
    ${"ticket". ($info->code & 0x0003)} = " selected";

    $amount				= 0;
    $dbres				= mysql_query("SELECT `code` FROM `[temp]` WHERE `area`='horserace'");
    $gamblers				= mysql_num_rows($dbres);
    while($info = mysql_fetch_object($dbres))
      $amount				+= (750*pow(2,($info->code & 0x0003)-1))*2;
    $amount				= $amount+20000;

    print <<<ENDHTML
  <tr><td class="mainTxt" align="center">
	<form method="POST"><table>
	<tr><td>Paard (1-50): <input type="text" name="horse" size=2 maxlength=2 value="$horse">
				<input type="button" onClick="document.forms[0].elements[0].value = Math.round(Math.random()*49+1);" value="Random">&nbsp;&nbsp;</td>
		<td width=125>Lot: <select name="ticket">
			<option vlaue="0"$ticket0>Geen</option><br>
			<option value="1"$ticket1> 25%: \$250</option><br>
			<option value="2"$ticket2> 50%: \$500</option><br>
			<option value="3"$ticket3>100%: \$1,000</option>
		</select></td>
		<td><input type="submit" name="submit" value="Ok" style="width: 75px;"></td></tr>
	</table></form>
  </td></tr>
  <tr><td class="mainTxt" align="center"><b><font style="font-size: 12pt;">Bedrag in de pot: \$$amount</font></b><br>
	Er zijn $gamblers mensen die meedoen</td></tr>
  <tr><td><br></td></tr>

  <tr><td class="subTitle"><b>Uitleg</b></td></tr>
  <tr><td class="mainTxt">
	Er zijn 50 paarden waar je op kan wedden, en per keer mag je maar op één paard wedden.<br><br>
	Er zijn drie soorten loten:<br><br>
		<table>
		<tr><td width=100>\$250</td>  <td>25% van het bedrag per winnaar</td></tr>
		<tr><td width=100>\$500</td>  <td>50% van het bedrag per winnaar</td></tr>
		<tr><td width=100>\$1,000</td>  <td>100% van het bedrag per winnaar</td></tr>
		</table><br>
	Stel er zit \$200,000 in de pot en er zijn 4 winnaars, dus dan is de prijs per winnaar \$50,000. Als je nu een lot
	van \$250 hebt dan krijg je <i>50000*0.25=12500</i>, met een lot van \$500 krijg je <i>50000*0.5=25000</i> en met
	een lot van \$1,000 krijg je gewoon het hele bedrag: \$50,000.<br><br>
	Je kan het paard dat je hebt gekozen veranderen of een duurder lot kopen, maar niet je lot verkopen of een goedkoper
	lot kopen.<br><br>
	De winnaars krijgen een SMS en het bedrag dat ze hebben gewonnen wordt op de bank gestort.
  </td></tr>
ENDHTML;
  }
  else {
    print <<<ENDHTML
  <tr><td class="subTitle"><b>Casino</b></td></tr>
  <tr><td class="mainTxt" align="center">
	<table cellpadding=0 cellspacing=0>
	<tr><td width=200 valign="top"><a href="casino.php?x=horserace">Paardenrace</a></td>
		<td>Tijden - 16:00&nbsp;/&nbsp;21:00</td></tr>
	</table>
  </td></tr>
ENDHTML;
  }

/* ------------------------- */ ?>
</table>

</body>


</html>