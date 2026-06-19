<?php /* ------------------------- */

  if($cron_pass != "secretcronpassword")
    exit;

  $horse				= rand(1,50);

  $dbres				= mysql_query("SELECT `code` FROM `[temp]` WHERE `area`='horserace'");
  while($x = mysql_fetch_object($dbres))
    $jackpot				+= (750*pow(2,($x->code & 0x0003)-1))*2;
  $jackpot				= $jackpot+20000;

  $dbres				= mysql_query("SELECT `login`,`code` FROM `[temp]` WHERE `area`='horserace' AND (`code` >> 2)=$horse");
  $gamblers				= mysql_num_rows($dbres);
  while($data = mysql_fetch_object($dbres)) {
    $amount				= floor($jackpot/$gamblers*(((25*pow(2,($data->code & 0x0003)-1))/100)));

    mysql_query("UPDATE `[users]` SET `bank`=`bank`+$amount WHERE `login`='{$data->login}'");
    mysql_query("INSERT INTO `[logs]`(`time`,`login`,`person`,`code`,`area`) values(NOW(),'*** Casino ***','{$data->login}',$amount,'donate')");
    mysql_query("INSERT INTO `[messages]`(`time`,`from`,`to`,`subject`,`message`) values(NOW(),'*** Casino ***','{$data->login}','Paardenrace','Gefeliciteerd! Je hebt \$$amount gewonnen')");
  }

  mysql_query("DELETE FROM `[temp]` WHERE `area`='horserace'");
  mysql_query("OPTIMIZE TABLE `[temp]`");
  mysql_query("INSERT INTO `[logs]`(`code`,`area`,`time`) values($horse,'horserace_num',NOW())");
  mysql_query("INSERT INTO `[logs]`(`code`,`area`,`time`) values($jackpot,'horserace_jackpot',NOW())");
  mysql_query("INSERT INTO `[logs]`(`code`,`area`,`time`) values($gamblers,'horserace_winners',NOW())");

/* ------------------------- */ ?>