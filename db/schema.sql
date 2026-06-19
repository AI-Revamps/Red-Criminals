-- Criminals schema — utf8mb4
-- Bracket table names are kept intentionally; rename happens in T-027.

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

DROP TABLE IF EXISTS `[weapons]`;
DROP TABLE IF EXISTS `[omnilog]`;
DROP TABLE IF EXISTS `[messages]`;
DROP TABLE IF EXISTS `[logs]`;
DROP TABLE IF EXISTS `[temp]`;
DROP TABLE IF EXISTS `[online]`;
DROP TABLE IF EXISTS `[users]`;
DROP TABLE IF EXISTS `[clans]`;
DROP TABLE IF EXISTS `[cron]`;


CREATE TABLE `[clans]` (
  `name`        VARCHAR(16)  NOT NULL,
  `owner`       VARCHAR(16)  NOT NULL,
  `started`     DATETIME     NOT NULL,
  `type`        INT          NOT NULL,
  `info`        TEXT         NOT NULL,
  `clicks`      INT          NOT NULL DEFAULT 0,
  `clickstoday` INT          NOT NULL DEFAULT 0,
  `cash`        INT          NOT NULL DEFAULT 0,
  `bank`        INT          NOT NULL DEFAULT 10000,
  `bankleft`    INT          NOT NULL DEFAULT 10,
  `bankmax`     INT          NOT NULL DEFAULT 10000,
  `attwins`     INT          NOT NULL DEFAULT 0,
  `attlosses`   INT          NOT NULL DEFAULT 0,
  `defwins`     INT          NOT NULL DEFAULT 0,
  `deflosses`   INT          NOT NULL DEFAULT 0,
  `land`        INT          NOT NULL DEFAULT 300,
  `homes`       INT          NOT NULL DEFAULT 2,
  `money_lvl1`  INT          NOT NULL DEFAULT 0,
  `money_lvl2`  INT          NOT NULL DEFAULT 0,
  `money_lvl3`  INT          NOT NULL DEFAULT 0,
  `def_lvl1`    INT          NOT NULL DEFAULT 0,
  `def_lvl2`    INT          NOT NULL DEFAULT 0,
  `def_lvl3`    INT          NOT NULL DEFAULT 0,
  `IPs`         TEXT         NOT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `[cron]` (
  `time` DATETIME,
  `name` VARCHAR(16) NOT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `[cron]` VALUES
  (NOW(), 'hour'),
  (NOW(), 'day'),
  (NOW(), 'week'),
  (NOW(), 'month'),
  (NOW(), 'horserace');


CREATE TABLE `[logs]` (
  `time`        DATETIME,
  `IP`          VARCHAR(45),
  `forwardedFor`VARCHAR(45),
  `login`       VARCHAR(16),
  `person`      VARCHAR(16),
  `code`        INT,
  `area`        VARCHAR(32)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `[messages]` (
  `id`          INT          NOT NULL AUTO_INCREMENT,
  `IP`          VARCHAR(45)  NOT NULL,
  `forwardedFor`VARCHAR(45),
  `time`        DATETIME,
  `from`        VARCHAR(16),
  `to`          VARCHAR(16),
  `subject`     VARCHAR(50)  NOT NULL,
  `message`     TEXT         NOT NULL,
  `read`        INT          NOT NULL DEFAULT 0,
  `inbox`       INT          NOT NULL DEFAULT 1,
  `outbox`      INT          NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `[omnilog]` (
  `time`        DATETIME,
  `login`       VARCHAR(16),
  `IP`          VARCHAR(45),
  `forwardedFor`VARCHAR(45),
  `file`        VARCHAR(64),
  `$_POST`      TEXT,
  `$_GET`       TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `[online]` (
  `time`     DATETIME,
  `IP`       VARCHAR(45),
  `login`    VARCHAR(16)  NOT NULL,
  `validate` VARCHAR(32),
  PRIMARY KEY (`login`),
  KEY (`IP`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `[temp]` (
  `id`          INT          NOT NULL AUTO_INCREMENT,
  `time`        DATETIME,
  `login`       VARCHAR(16),
  `IP`          VARCHAR(45),
  `forwardedFor`VARCHAR(45),
  `code`        INT UNSIGNED NOT NULL,
  `area`        VARCHAR(32),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `[users]` (
  `id`                    INT          NOT NULL AUTO_INCREMENT,
  `signup`                DATETIME,
  `login`                 VARCHAR(16),
  `pass`                  VARCHAR(255) NOT NULL DEFAULT '',
  `level`                 INT          NOT NULL DEFAULT 1,
  `IP`                    VARCHAR(45),
  `email`                 VARCHAR(64),
  `type`                  INT,
  `url`                   VARCHAR(128) NOT NULL DEFAULT '',
  `info`                  TEXT         NOT NULL,
  `cash`                  INT          NOT NULL DEFAULT 500,
  `bank`                  INT          NOT NULL DEFAULT 500,
  `bankleft`              INT          NOT NULL DEFAULT 5,
  `bankmax`               INT          NOT NULL DEFAULT 2500,
  `clicks`                INT          NOT NULL DEFAULT 0,
  `clickstoday`           INT          NOT NULL DEFAULT 0,
  `attack`                INT          NOT NULL DEFAULT 0,
  `defence`               INT          NOT NULL DEFAULT 0,
  `attwins`               INT          NOT NULL DEFAULT 0,
  `attlosses`             INT          NOT NULL DEFAULT 0,
  `defwins`               INT          NOT NULL DEFAULT 0,
  `deflosses`             INT          NOT NULL DEFAULT 0,
  `clan`                  VARCHAR(26)  NOT NULL DEFAULT '',
  `clanlevel`             INT          NOT NULL DEFAULT 0,
  `bonus`                 TEXT         NOT NULL,
  `turns`                 INT          NOT NULL DEFAULT 100,
  `showonline`            INT          NOT NULL DEFAULT 1,
  `online`                DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `activated`             INT          NOT NULL DEFAULT 0,
  `Mes`                   INT          NOT NULL DEFAULT 0,
  `Walter P99`            INT          NOT NULL DEFAULT 0,
  `Uzi`                   INT          NOT NULL DEFAULT 0,
  `MP5k`                  INT          NOT NULL DEFAULT 0,
  `Flashbang`             INT          NOT NULL DEFAULT 0,
  `Granaat`               INT          NOT NULL DEFAULT 0,
  `Shotgun`               INT          NOT NULL DEFAULT 0,
  `G36C`                  INT          NOT NULL DEFAULT 0,
  `SIG 552`               INT          NOT NULL DEFAULT 0,
  `Ak47`                  INT          NOT NULL DEFAULT 0,
  `Ak Beta`               INT          NOT NULL DEFAULT 0,
  `Scherpschut geweer`    INT          NOT NULL DEFAULT 0,
  `M4`                    INT          NOT NULL DEFAULT 0,
  `Granaat Lanceerder`    INT          NOT NULL DEFAULT 0,
  `Bazooka`               INT          NOT NULL DEFAULT 0,
  `Kogelvrij vest`        INT          NOT NULL DEFAULT 0,
  `Bulldog`               INT          NOT NULL DEFAULT 0,
  `Camera`                INT          NOT NULL DEFAULT 0,
  `Hek`                   INT          NOT NULL DEFAULT 0,
  `Muur`                  INT          NOT NULL DEFAULT 0,
  `Bunker`                INT          NOT NULL DEFAULT 0,
  `Mobieltje`             INT          NOT NULL DEFAULT 0,
  `FN P90`                INT          NOT NULL DEFAULT 0,
  `Chip`                  INT          NOT NULL DEFAULT 0,
  `Helm`                  INT          NOT NULL DEFAULT 0,
  `Politie wagen`         INT          NOT NULL DEFAULT 0,
  `IPs`                   TEXT         NOT NULL,
  `blocklist`             TEXT         NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `[weapons]` (
  `id`      INT          NOT NULL AUTO_INCREMENT,
  `name`    VARCHAR(30)  NOT NULL,
  `area`    INT,
  `costs`   INT,
  `url`     VARCHAR(40),
  `attack`  INT,
  `defence` INT,
  `max`     TEXT,
  `eval`    TEXT,
  `error`   TEXT,
  `extra`   TEXT,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `[weapons]` VALUES
(1,'Mes',1,2000,'item-Knife',20,20,'1 per $type_s (Je hebt $num $type_p die dit wapen nog niet hebben)','$num = $data->clicks-$data->Mes; return $num;','Al je $type_p hebben al een mes',NULL),
(2,'Walter P99',1,5000,'item-Walter_P99',50,50,'1 per $type_s (Je hebt $num $type_p die dit wapen nog niet hebben)','$num = $data->clicks-$data->{\'Walter P99\'}; return $num;','Al je $type_p hebben al een Walter P99',NULL),
(3,'Uzi',1,6000,'item-Uzi',65,65,'1 per $type_s (Je hebt $num $type_p die dit wapen nog niet hebben)','$num = $data->clicks-$data->Uzi; return $num;','Al je $type_p hebben al een uzi',NULL),
(4,'Flashbang',1,10000,'item-Flashbang',110,110,'1 per $type_s (Je hebt $num $type_p die deze granaat nog niet hebben)','$num = $data->clicks-$data->Flashbang; return $num;','Al je $type_p hebben al een flashbang',NULL),
(5,'Granaat',1,15000,'item-Grenade',170,170,'1 per $type_s (Je hebt $num $type_p die deze granaat nog niet hebben)','$num = $data->clicks-$data->Granaat; return $num;','Al je $type_p hebben al een granaat',NULL),
(6,'MP5k',1,7500,'item-MP5k',80,80,'Je hebt $num $type_p die dit wapen kunnen dragen','$num = $data->clicks-$data->MP5k-$data->Shotgun-$data->G36C-$data->{\'SIG 552\'}-$data->Ak47-$data->{\'Ak Beta\'}-$data->{\'Scherpschut geweer\'}-$data->M4-$data->{\'Granaat Lanceerder\'}-$data->Bazooka; return $num;','Je hebt geen $type_s die dit wapen kan dragen',NULL),
(7,'Shotgun',1,17500,'item-Shotgun',200,200,'Je hebt $num $type_p die dit wapen kunnen dragen','$num = $data->clicks-$data->MP5k-$data->Shotgun-$data->G36C-$data->{\'SIG 552\'}-$data->Ak47-$data->{\'Ak Beta\'}-$data->{\'Scherpschut geweer\'}-$data->M4-$data->{\'Granaat Lanceerder\'}-$data->Bazooka; return $num;','Je hebt geen $type_s die dit wapen kan dragen',NULL),
(8,'G36C',1,22500,'item-G36C',270,270,'Je hebt $num $type_p die dit wapen kunnen dragen','$num = $data->clicks-$data->MP5k-$data->Shotgun-$data->G36C-$data->{\'SIG 552\'}-$data->Ak47-$data->{\'Ak Beta\'}-$data->{\'Scherpschut geweer\'}-$data->M4-$data->{\'Granaat Lanceerder\'}-$data->Bazooka; return $num;','Je hebt geen $type_s die dit wapen kan dragen',NULL),
(9,'SIG 552',1,25000,'item-SIG_552',310,310,'Je hebt $num $type_p die dit wapen kunnen dragen','$num = $data->clicks-$data->MP5k-$data->Shotgun-$data->G36C-$data->{\'SIG 552\'}-$data->Ak47-$data->{\'Ak Beta\'}-$data->{\'Scherpschut geweer\'}-$data->M4-$data->{\'Granaat Lanceerder\'}-$data->Bazooka; return $num;','Je hebt geen $type_s die dit wapen kan dragen',NULL),
(10,'Ak47',1,30000,'item-Ak47',390,390,'Je hebt $num $type_p die dit wapen kunnen dragen','$num = $data->clicks-$data->MP5k-$data->Shotgun-$data->G36C-$data->{\'SIG 552\'}-$data->Ak47-$data->{\'Ak Beta\'}-$data->{\'Scherpschut geweer\'}-$data->M4-$data->{\'Granaat Lanceerder\'}-$data->Bazooka; return $num;','Je hebt geen $type_s die dit wapen kan dragen',NULL),
(11,'Ak Beta',1,40000,'item-Ak_Beta',570,570,'Je hebt $num $type_p die dit wapen kunnen dragen','$num = $data->clicks-$data->MP5k-$data->Shotgun-$data->G36C-$data->{\'SIG 552\'}-$data->Ak47-$data->{\'Ak Beta\'}-$data->{\'Scherpschut geweer\'}-$data->M4-$data->{\'Granaat Lanceerder\'}-$data->Bazooka; return $num;','Je hebt geen $type_s die dit wapen kan dragen',NULL),
(12,'Scherpschut geweer',1,45000,'item-Sniper_rifle',670,670,'Je hebt $num $type_p die dit wapen kunnen dragen','$num = $data->clicks-$data->MP5k-$data->Shotgun-$data->G36C-$data->{\'SIG 552\'}-$data->Ak47-$data->{\'Ak Beta\'}-$data->{\'Scherpschut geweer\'}-$data->M4-$data->{\'Granaat Lanceerder\'}-$data->Bazooka; return $num;','Je hebt geen $type_s die dit wapen kan dragen',NULL),
(13,'M4',1,50000,'item-M4',780,780,'Je hebt $num $type_p die dit wapen kunnen dragen','$num = $data->clicks-$data->MP5k-$data->Shotgun-$data->G36C-$data->{\'SIG 552\'}-$data->Ak47-$data->{\'Ak Beta\'}-$data->{\'Scherpschut geweer\'}-$data->M4-$data->{\'Granaat Lanceerder\'}-$data->Bazooka; return $num;','Je hebt geen $type_s die dit wapen kan dragen',NULL),
(14,'Granaat Lanceerder',1,60000,'item-Grenade_Launcher',1030,1030,'Je hebt $num $type_p die dit wapen kunnen dragen','$num = $data->clicks-$data->MP5k-$data->Shotgun-$data->G36C-$data->{\'SIG 552\'}-$data->Ak47-$data->{\'Ak Beta\'}-$data->{\'Scherpschut geweer\'}-$data->M4-$data->{\'Granaat Lanceerder\'}-$data->Bazooka; return $num;','Je hebt geen $type_s die dit wapen kan dragen',NULL),
(15,'Bazooka',1,75000,'item-Bazooka',1490,1490,'Je hebt $num $type_p die dit wapen kunnen dragen','$num = $data->clicks-$data->MP5k-$data->Shotgun-$data->G36C-$data->{\'SIG 552\'}-$data->Ak47-$data->{\'Ak Beta\'}-$data->{\'Scherpschut geweer\'}-$data->M4-$data->{\'Granaat Lanceerder\'}-$data->Bazooka; return $num;','Je hebt geen $type_s die dit wapen kan dragen',NULL),
(16,'Kogelvrij vest',2,12500,'item-Bulletproof_vest',140,140,'1 per $type_s (Je hebt $num $type_p die dit vest nog niet hebben)','$num = $data->clicks-$data->{\'Kogelvrij vest\'}; return $num;','Je hebt geen $type_s die dit vest kan dragen',NULL),
(17,'Bulldog',3,2500,'item-Bulldog',0,30,'5 (Je kan nog $num honden meer hebben)','$num = 5-$data->Bulldog; return $num;','Je hebt al 5 honden',NULL),
(18,'Camera',3,8000,'item-Cam',0,90,'7 (Je kan nog $num cameras plaatsen)','$num = 7-$data->Camera; return $num;','Je hebt al 7 cameras',NULL),
(19,'Hek',3,15000,'item-Barbed_wire',0,170,'3 (Je kan nog $num hekken neerzetten)','$num = 3-$data->Hek; return $num;','Je hebt al 3 hekken',NULL),
(20,'Muur',3,20000,'item-Stone_wall',0,240,'3 (Je kan nog $num muren bouwen)','$num = 3-$data->Muur; return $num;','Je hebt al 3 muren',NULL),
(21,'Bunker',3,35000,'item-Bunker',0,470,'5 (Je kan nog $num bunkers bouwen)','$num = 5-$data->Bunker; return $num;','Je hebt al 5 bunkers',NULL),
(22,'Mobieltje',4,1000,'item-Cellphone',NULL,NULL,'1 (Je kan nog $num mobieltjes kopen)','$num = 1-$data->Mobieltje; return $num;','Je hebt al een mobieltje','Als je een mobiel hebt kun je berichten versturen en ontvangen'),
(23,'FN P90',5,50000,'item-FN_P90',900,900,'1 per junkie (Je hebt nog $num junkies die dit wapen kunnen dragen)','$num = $data->clicks-$data->{\'FN P90\'}; return $num;','Al je junkies hebben dit wapen al',NULL),
(24,'Chip',6,25000,'item-Chip',400,400,'1 per kloon (Je hebt $num klonen die nog geen chip hebben)','$num = $data->clicks-$data->Chip; return $num;','Al je klonen hebben al een chip in hun hoofd',NULL),
(25,'Helm',7,20000,'item-Helmet',240,240,'1 per agent (Je hebt nog $num agenten zonder helm)','$num = $data->clicks-$data->Helm; return $num;','Elke agent heeft al een helm',NULL),
(26,'Politie wagen',7,35000,'item-Police_car',470,470,'1 per agent (Je kan nog $num wagens kopen)','$num = $data->clicks-$data->{\'Politie wagen\'}; return $num;','Elke agent heeft al een wagen',NULL),
(27,'Huis',8,25000,'item-Home',NULL,NULL,'100m<sup>2</sup> (Je hebt nog ${num}m<sup>2</sup>)','$num = $clan->land-($clan->homes*100+$clan->money_lvl2*150+$clan->money_lvl3*200+$clan->def_lvl1*25+$clan->def_lvl2*100+$clan->def_lvl3*150); $num -= ($clan->type == 3) ? 0 : $clan->money_lvl1*100; return ($num >= 100) ? 1 : 0;','Je hebt niet genoeg land om een huis te bouwen','In ieder huis kunnen 5 clan-members'),
(28,'Muur',8,50000,'item-Stone_wall',NULL,3000,'100m<sup>2</sup> (Je hebt nog ${num}m<sup>2</sup>)','$num = $clan->land-($clan->homes*100+$clan->money_lvl2*150+$clan->money_lvl3*200+$clan->def_lvl1*25+$clan->def_lvl2*100+$clan->def_lvl3*150); $num -= ($clan->type == 3) ? 0 : $clan->money_lvl1*100; return ($num >= 100) ? 1 : 0;','Je hebt niet genoeg land om een muur te bouwen',NULL),
(29,'Coffeeshop',9,90000,'item-Joint',NULL,NULL,'100m<sup>2</sup> (Je hebt nog ${num}m<sup>2</sup>)','$num = $clan->land-($clan->homes*100+$clan->money_lvl1*100+$clan->money_lvl2*150+$clan->money_lvl3*200+$clan->def_lvl1*25+$clan->def_lvl2*100+$clan->def_lvl3*150); return ($num >= 100) ? 1 : 0;','Je hebt niet genoeg land om een coffeeshop te bouwen','Met een coffeeshop verdient elke clan-member per uur:<br>Bank: $150,contant: $50'),
(30,'Chemie Lab',10,90000,'item-Alchemy',NULL,NULL,'100m<sup>2</sup> (Je hebt nog ${num}m<sup>2</sup>)','$num = $clan->land-($clan->homes*100+$clan->money_lvl1*100+$clan->money_lvl2*150+$clan->money_lvl3*200+$clan->def_lvl1*25+$clan->def_lvl2*100+$clan->def_lvl3*150); return ($num >= 100) ? 1 : 0;','Je hebt niet genoeg land om een lab te bouwen','Met een chemie lab verdient elke clan-member per uur:<br>Bank: $100,contant: $100'),
(31,'Aandeel',11,90000,'item-Business',NULL,NULL,'1 Manager (Je hebt nog $num managers)','$dbresX = mysql_query("SELECT `id` FROM ``[users]`` WHERE `clan`=\'{$clan->name}\' AND `clanlevel`=6"); $num = (mysql_num_rows($dbresX)+1)-$clan->money_lvl1; return $num;','Je hebt geen manager om deze aandelen in de gaten te houden','Per manager verdient iedereen in het corps:<br>Bank: $200 tot $400 per uur');
