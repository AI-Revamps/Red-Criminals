<?php /* ------------------------- */

  include("_include-config.php");

/* ------------------------- */ ?>
<html>


<head>
<title>[( Criminals )]</title>
<link rel="stylesheet" type="text/css" href="<?php echo ($_COOKIE['v'] == 2) ? "css-v2.css" : "css-v1.css"; ?>">

</head>


<body style="background: #000000">
<table class="main" style="background: #000000" align="center" height=100% cellpadding=0 cellspacing=0>
<?php /* ------------------------- */

  if(isset($_GET['x'])) {
    $dbres				= mysql_query("SELECT `login`,`cash`,`bank`,`clicks`,`clickstoday`,`type`,`IPs` FROM `[users]` WHERE `login`='{$_GET['x']}' AND `activated`=1");
    if($data = mysql_fetch_object($dbres)) {
      $clientIP				= $_SERVER['REMOTE_ADDR'];
      $forwardedFor			= ($_SERVER['HTTP_X_FORWARDED_FOR'] == "") ? $_SERVER['HTTP_CLIENT_IP'] : $_SERVER['HTTP_X_FORWARDED_FOR'];
      if(preg_match("/$clientIP/",$data->IPs) == 0 && ($forwardedFor == "" || preg_match("/$forwardedFor/",$data->IPs) == 0)) {
        if($data->clickstoday < 50) {
          $sentence			= Array(
						Array("","{$data->login} geeft je een plastic zakje...",
							"{$data->login} vraagt of hij een test met je mag doen...",
							"{$data->login} geeft je een formulier..."),
						Array("",'Je neemt het zakje aan en ziet dat er wit poeder in zit. Wanneer je
								aan dit poeder ruikt, komt er een vreemd gevoel over je heen.
								Na een paar minuten trekt het gevoel weg, maar je wil meer...
								Je bent verslaafd!<br>
								{$data->login} heeft nu {$data->clicks} junkies',
							'Je gaat bij {$data->login} naar binnen, maar opeens voel je een
								harde klap op je achterhoofd. Wanneer je wakker wordt, zit je
								vastgebonden in een stoel, en tegenover je ligt nog iemand.
								Wanneer je beter kijkt, blijk jij het te zijn! Je bent
								gekloond!<br>
								{$data->login} heeft nu {$data->clicks} klonen',
							'Meteen nadat je het formulier hebt ingevuld, word je geblindoekt en
								in een wagen gegooid. Na een paar uur rijden wordt de
								blindoek weggehaald, en je ziet dat je op een trainings-basis
								bent!<br>
								{$data->login} heeft nu {$data->clicks} agenten')
					  );

          $dbres			= mysql_query("SELECT * FROM `[temp]` WHERE `id`='{$_POST['id']}' AND `code`='{$_POST['code']}' AND `area`='click'");
          if(($check = mysql_fetch_object($dbres)) && $check->IP == $clientIP) {
            if($data->clicks < 25) {
              $data->cash		+= 1000;
              $data->bank		+= 1000;
            }
            else if($data->clicks >= 25 && $data->clicks < 50) {
              $data->cash		+= 750;
              $data->bank		+= 750;
            }
            else {
              $data->cash		+= 500;
              $data->bank		+= 500;
            }
            $data->clicks		+= 1;
            $data->clickstoday		+= 1;
            mysql_query("UPDATE `[users]` SET `clicks`={$data->clicks},`clickstoday`={$data->clickstoday},`cash`={$data->cash},`bank`={$data->bank},`IPs`='{$data->IPs},$clientIP' WHERE `login`='{$data->login}'");

            if(isset($_SESSION['login']))
              mysql_query("INSERT INTO `[logs]`(`time`,`login`,`person`,`code`,`area`) values(NOW(),'{$_SESSION['login']}','{$data->login}',{$data->clicks},'click')");

            include("_include-banners.php");
            $sentence			= eval("return (\"{$sentence[1][$data->type]}\");");
            print <<<ENDHTML
  <tr><td class="mainTxt" align="center" width=800>
	<br><b>$sentence</b>
  </td></tr>
  <tr><td class="mainTxt" align="center" height=5><b><a href="/criminals">Klik hier</a> om je aan te melden voor Criminals</b></td></tr>
  <tr><td align="center" bgcolor="#000000" height=5><br><br>$bannercode</td></tr>
ENDHTML;
          }
          else {
            include("_include-banners.php");
            $code			= rand(100000,999999);
            mysql_query("INSERT INTO `[temp]`(login,IP,code,area,time) values('{$data->login}','$clientIP','$code','click',NOW())");
            $id				= mysql_insert_id();
            $sentence			= eval("return (\"{$sentence[0][$data->type]}\");");
            print <<<ENDHTML
  <tr><td class="mainTxt" align="center" width=800>
	<br><b>$sentence</b>
	<form method="post">
		<input type="hidden" name="id" value="$id">
		<input type="hidden" name="code" value="$code">
		<input type="submit" value="Doorgaan" style="border: 3px outset #C85A5A">
	</form>
  </td></tr>
  <tr><td align="center" bgcolor="#000000" height=5><br><br>$bannercode</td></tr>
ENDHTML;
          }
        }
        else {
          $type				= Array("","junkies","klonen","agenten");
          $type				= $type[$data->type];
          print "  <tr><td class=\"mainTxt\" align=\"center\" width=800><br><b>{$data->login} heeft vandaag al 50 $type opgeleid</b></td></tr>\n";
          print "  <tr><td class=\"mainTxt\" align=\"center\" height=5><b><a href=\"/criminals\">Klik hier</a> om je aan te melden voor Criminals</b></td></tr>\n";
          include("_include-banners.php");
          print "  <tr><td align=\"center\" bgcolor=\"#000000\" height=5><br><br>$bannercode</td></tr>\n";
        }
      }
      else {
        $type				= Array("","junkie","kloon","agent");
        $type				= $type[$data->type];
        print "  <tr><td class=\"mainTxt\" align=\"center\" width=800><br><b>Je bent al een $type van {$data->login}</b></td></tr>\n";
        print "  <tr><td class=\"mainTxt\" align=\"center\" height=5><b><a href=\"/criminals\">Klik hier</a> om je aan te melden voor Criminals</b></td></tr>\n";
        include("_include-banners.php");
        print "  <tr><td align=\"center\" bgcolor=\"#000000\" height=5><br><br>$bannercode</td></tr>\n";
      }
    }
  }
  else if(isset($_GET['clan'])) {
    $dbres				= mysql_query("SELECT `name`,`cash`,`bank`,`clicks`,`clickstoday`,`type`,`IPs` FROM `[clans]` WHERE `name`='{$_GET['clan']}'");
    if($clan = mysql_fetch_object($dbres)) {
      $clientIP				= $_SERVER['REMOTE_ADDR'];
      $forwardedFor			= ($_SERVER['HTTP_X_FORWARDED_FOR'] == "") ? $_SERVER['HTTP_CLIENT_IP'] : $_SERVER['HTTP_X_FORWARDED_FOR'];
      if(preg_match("/$clientIP/",$clan->IPs) == 0 && ($forwardedFor == "" || preg_match("/$forwardedFor/",$clan->IPs) == 0)) {
        if($clan->clickstoday < 50) {
          $sentence			= Array(
						Array("","Iemand tikt je op je schouder...",
							"Iemand geeft je een zakje waarop staat \"NIEUW! X-103\"...",
							"Wanneer je naar huis fietst word je aangehouden door een agent..."),
						Array("","Je draait je om en je kan nog net op tijd een vuist ontwijken,
								maar je ziet dat er meerdere mensen rondom je staan. Je
								leegt je zakken en rent hard weg.<br>
								Je bent beroofd door {$clan->name}!",
							"Je neemt het aan en ziet dat er chips in zit. Je neemt er wat van,
								maar na een handvol begin je duizelig te worden en je valt
								flauw. Wanneer je weer bijkomt, merk je dat al je waardevolle
								bezittingen weg zijn.<br>
								Je bent beroofd door {$clan->name}!",
							"Je achterlicht is kapot en je bent net door rood gereden. Je fiets
								wordt in beslag genomen en je krijgt een bekeuring, tenzij
								je bereidt bent een kleine \"donatie\" aan het politie corps
								te schenken...<br>
								Je hebt {$clan->name} omgekocht!")
					  );

          $dbres			= mysql_query("SELECT * FROM `[temp]` WHERE `id`='{$_POST['id']}' AND `code`='{$_POST['code']}' AND `area`='clanclick'");
          if(($check = mysql_fetch_object($dbres)) && $check->IP == $clientIP) {
            $clan->cash			+= 2500;
            $clan->bank			+= 2500;
            $clan->clicks		+= 1;
            $clan->clickstoday		+= 1;
            mysql_query("UPDATE `[clans]` SET `clicks`={$clan->clicks},`clickstoday`={$clan->clickstoday},`cash`={$clan->cash},`bank`={$clan->bank},`IPs`='{$clan->IPs},$clientIP' WHERE `name`='{$clan->name}'");

            include("_include-banners.php");
            $sentence			= $sentence[1][$clan->type];
            print <<<ENDHTML
  <tr><td class="mainTxt" align="center" width=800>
	<br><b>$sentence</b>
  </td></tr>
  <tr><td class="mainTxt" align="center" height=5><b><a href="/criminals">Klik hier</a> om je aan te melden voor Criminals</b></td></tr>
  <tr><td align="center" bgcolor="#000000" height=5><br><br>$bannercode</td></tr>
ENDHTML;
          }
          else {
            include("_include-banners.php");
            $code			= rand(100000,999999);
            mysql_query("INSERT INTO `[temp]`(login,IP,code,area,time) values('{$clan->name}','$clientIP','$code','clanclick',NOW())");
            $id				= mysql_insert_id();
            $sentence			= $sentence[0][$clan->type];
            print <<<ENDHTML
  <tr><td class="mainTxt" align="center" width=800>
	<br><b>$sentence</b>
	<form method="post">
		<input type="hidden" name="id" value="$id">
		<input type="hidden" name="code" value="$code">
		<input type="submit" value="Doorgaan" style="border: 3px outset #C85A5A">
	</form>
  </td></tr>
  <tr><td align="center" bgcolor="#000000" height=5><br><br>$bannercode</td></tr>
ENDHTML;
          }
        }
        else {
          $type				= Array("","beroofd","beroofd","bekeurd");
          $type				= $type[$clan->type];
          print "  <tr><td class=\"mainTxt\" align=\"center\" width=800><br><b>{$clan->name} heeft vandaag al 50 mensen $type</b></td></tr>\n";
          print "  <tr><td class=\"mainTxt\" align=\"center\" height=5><b><a href=\"/criminals\">Klik hier</a> om je aan te melden voor Criminals</b></td></tr>\n";
          include("_include-banners.php");
          print "  <tr><td align=\"center\" bgcolor=\"#000000\" height=5><br><br>$bannercode</td></tr>\n";
        }
      }
      else {
        $sentece			= Array("","Je bent al beroofd door {$clan->name} en bent nu blut...",
							"Je bent al beroofd door {$clan->name} en bent nu blut...",
							"Je hebt {$clan->name} al omgekocht, dus ze laten je gaan");
        $sentence			= $sentece[$clan->type];
        print "  <tr><td class=\"mainTxt\" align=\"center\" width=800><br><b>$sentence</b></td></tr>\n";
        print "  <tr><td class=\"mainTxt\" align=\"center\" height=5><b><a href=\"/criminals\">Klik hier</a> om je aan te melden voor Criminals</b></td></tr>\n";
        include("_include-banners.php");
        print "  <tr><td align=\"center\" bgcolor=\"#000000\" height=5><br><br>$bannercode</td></tr>\n";
      }
    }
  }

/* ------------------------- */ ?>
</table>

</body>


</html>