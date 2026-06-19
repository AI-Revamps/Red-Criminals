<?php /* ------------------------- */

  if($cron_pass != "secretcronpassword")
    exit;

  mysql_query("UPDATE `[users]` SET `IPs`=''");
  mysql_query("UPDATE `[clans]` SET `IPs`=''");
  mysql_query("DELETE FROM `[logs]` WHERE `area`='click'");
  mysql_query("OPTIMIZE TABLE `[logs]`");

/* ------------------------- */ ?>