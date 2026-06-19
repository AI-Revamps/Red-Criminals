<?php /* ------------------------- */

  if($cron_pass != "secretcronpassword")
    exit;

  mysql_query("DELETE FROM `[temp]` WHERE `area`!='signup' AND `area`!='horserace' AND `time`+60*60*24*7 < NOW()");
  mysql_query("DELETE FROM `[users]` WHERE `activated`=0 AND `signup`+60*60*24*14 < NOW()");
  mysql_query("OPTIMIZE TABLE `[temp]`");
  mysql_query("OPTIMIZE TABLE `[users]`");

/* ------------------------- */ ?>