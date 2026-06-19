-- Seed data voor lokale ontwikkeling
-- Wachtwoord voor alle testgebruikers: 'test123' (opgeslagen als MD5, vervangen in T-030)

INSERT INTO `[users]`
  (`signup`,`login`,`pass`,`level`,`IP`,`email`,`type`,`url`,`info`,
   `cash`,`bank`,`bankleft`,`bankmax`,`clicks`,`clickstoday`,
   `attack`,`defence`,`attwins`,`attlosses`,`defwins`,`deflosses`,
   `clan`,`clanlevel`,`bonus`,`turns`,`showonline`,`online`,`activated`,
   `Mes`,`Walter P99`,`Uzi`,`MP5k`,`Flashbang`,`Granaat`,`Shotgun`,
   `G36C`,`SIG 552`,`Ak47`,`Ak Beta`,`Scherpschut geweer`,`M4`,
   `Granaat Lanceerder`,`Bazooka`,`Kogelvrij vest`,`Bulldog`,`Camera`,
   `Hek`,`Muur`,`Bunker`,`Mobieltje`,`FN P90`,`Chip`,`Helm`,
   `Politie wagen`,`IPs`,`blocklist`)
VALUES
  -- Drugsdealer (type 1)
  (NOW(),'dealer1',MD5('test123'),1,'127.0.0.1','dealer1@test.local',1,'','',
   5000,5000,5,2500,3,0,
   60,60,2,1,0,0,
   'TestClan',1,'',100,1,NOW(),1,
   1,1,1,0,0,0,0,
   0,0,0,0,0,0,
   0,0,1,0,0,
   0,0,0,0,0,0,0,
   0,'',''),

  -- Wetenschapper (type 2)
  (NOW(),'scientist1',MD5('test123'),1,'127.0.0.2','scientist1@test.local',2,'','',
   8000,3000,5,2500,5,0,
   100,100,3,2,1,0,
   'TestClan',2,'',100,1,NOW(),1,
   1,1,0,1,0,0,0,
   0,0,0,0,0,0,
   0,0,1,0,0,
   0,0,0,0,0,0,0,
   0,'',''),

  -- Agent (type 3)
  (NOW(),'agent1',MD5('test123'),1,'127.0.0.3','agent1@test.local',3,'','',
   3000,10000,5,2500,4,0,
   80,120,1,0,2,1,
   'PolitieClan',9,'',100,1,NOW(),1,
   1,0,0,0,0,0,0,
   0,0,0,0,0,0,
   0,0,0,0,0,
   0,0,0,0,0,1,1,
   1,'',''),

  -- Admin-gebruiker (level heeft bit 0x01 = toegang tot clan aanmaken etc.)
  (NOW(),'admin',MD5('test123'),255,'127.0.0.1','admin@test.local',1,'','',
   999999,999999,99,999999,10,0,
   500,500,10,0,0,0,
   '','',100,1,NOW(),1,
   '',0,'',100,1,NOW(),1,
   0,0,0,0,0,0,0,
   0,0,0,0,0,0,
   0,0,0,0,0,
   0,0,0,0,0,0,0,
   0,'','');

-- Testclans
INSERT INTO `[clans]`
  (`name`,`owner`,`started`,`type`,`info`,`cash`,`bank`,`land`,`homes`,`IPs`)
VALUES
  ('TestClan','dealer1',NOW(),1,'Een clan voor testdealers en wetenschappers',500,10000,600,2,''),
  ('PolitieClan','agent1',NOW(),3,'De politiebrigade',500,10000,300,2,'');

-- Koppel dealer1 en scientist1 aan TestClan als lid
UPDATE `[users]` SET `clan`='TestClan', `clanlevel`=9 WHERE `login`='dealer1';
UPDATE `[users]` SET `clan`='TestClan', `clanlevel`=1 WHERE `login`='scientist1';
