<?php /* ------------------------- */

  $OMNILOG				= 1;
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
  <tr><td class="subTitle"><b>Bank</b></td></tr>
<?php /* ------------------------- */

  if(isset($_POST['out']) && preg_match('/^[0-9]+$/',$_POST['amount'])) {
    if($_POST['amount'] <= $data->bank) {
      $data->cash			+= $_POST['amount'];
      $data->bank			-= $_POST['amount'];
      mysql_query("UPDATE `[users]` SET `bank`={$data->bank},`cash`={$data->cash} WHERE `login`='{$data->login}'");
    }
    else
      print "  <tr><td class=\"mainTxt\">Zoveel geld staat er niet op de bank</td></tr>\n";
  }
  else if(isset($_POST['in']) && preg_match('/^[0-9]+$/',$_POST['amount'])) {
    if($_POST['amount'] <= $data->cash) {
      if($_POST['amount'] <= $data->bankmax) {
        if($data->bankleft > 0) {
          $data->cash			-= $_POST['amount'];
          $data->bank			+= $_POST['amount'];
          $data->bankleft--;
          mysql_query("UPDATE `[users]` SET `bank`={$data->bank},`cash`={$data->cash},`bankleft`={$data->bankleft} WHERE `login`='{$data->login}'");
        }
        else
          print "  <tr><td class=\"mainTxt\">Je kan niet meer storten vandaag</td></tr>\n";
      }
      else
        print "  <tr><td class=\"mainTxt\">Je mag maar \${$data->bankmax},- per keer storten</td></tr>\n";
    }
    else
      print "  <tr><td class=\"mainTxt\">Zoveel geld heb je niet</td></tr>\n";
  }

  print <<<ENDHTML
  <tr><td class="mainTxt" align="center">
	Je mag nog {$data->bankleft}x geld storten (max. \${$data->bankmax} per keer)
	<table align="center">
	  <tr><td width=100>Contant:</td>	<td align="right">\${$data->cash}</td></tr>
	  <tr><td width=100>Op de bank:</td>	<td align="right">\${$data->bank}</td></tr>
	</table>
	<form method="post"><table align="center">
	  <tr><td align="center">\$<input type="text" name="amount">,-
		<input type="submit" name="out"  value="Uit" style="width: 100;">
		<input type="submit" name="in" value="In"  style="width: 100;"></td></tr>
	</table></form>
  </td></tr>
ENDHTML;

/* ------------------------- */ ?>
</table>

</body>


</html>