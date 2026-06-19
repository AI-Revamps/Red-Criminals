<?php /* ------------------------- */

  if($cron_pass != "secretcronpassword")
    exit;

  mysql_query("TRUNCATE TABLE `backup-[users]`");
  mysql_query("OPTIMIZE TABLE `backup-[users]`");
  mysql_query("INSERT INTO `backup-[users]` SELECT * FROM `[users]`");

  mysql_query("UPDATE `[users]` SET `bankleft`=3 WHERE (`attack`+`defence`)/2 > 10000");
  mysql_query("UPDATE `[users]` SET `bankleft`=4 WHERE (`attack`+`defence`)/2 < 10000");
  mysql_query("UPDATE `[users]` SET `bankleft`=5 WHERE (`attack`+`defence`)/2 < 5000");
  mysql_query("UPDATE `[users]` SET `bank`=`bank`*1.05,`clickstoday`=0");

  mysql_query("UPDATE `[clans]` SET `bank`=`bank`*1.05,`bankleft`=10,`clickstoday`=0");

  mysql_query("OPTIMIZE TABLE `[clans]`");
  mysql_query("OPTIMIZE TABLE `[logs]`");
  mysql_query("OPTIMIZE TABLE `[temp]`");
  mysql_query("OPTIMIZE TABLE `[users]`");

/* ------------------------- */ ?>