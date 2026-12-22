<?php
require __DIR__.'/config.php';
try {
 $server=new PDO('mysql:host='.DB_HOST.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $server->exec('CREATE DATABASE IF NOT EXISTS `'.DB_NAME.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
 $server->exec('USE `'.DB_NAME.'`');
 $server->exec("CREATE TABLE IF NOT EXISTS users(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,phone VARCHAR(32) NULL,password VARCHAR(255) NOT NULL,role ENUM('admin','user') NOT NULL DEFAULT 'user',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
 $server->exec("CREATE TABLE IF NOT EXISTS cars(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,brand VARCHAR(80) NOT NULL,model VARCHAR(120) NOT NULL,year SMALLINT UNSIGNED NOT NULL,price DECIMAL(12,2) NOT NULL,mileage INT UNSIGNED NOT NULL DEFAULT 0,transmission VARCHAR(50) NOT NULL,fuel VARCHAR(50) NOT NULL,color VARCHAR(20) NOT NULL DEFAULT 'Silver',image_url TEXT NOT NULL,description TEXT NOT NULL,status ENUM('available','sold') NOT NULL DEFAULT 'available',featured TINYINT(1) NOT NULL DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
 $colorColumn=$server->query("SHOW COLUMNS FROM cars LIKE 'color'")->fetch();
 if(!$colorColumn){$server->exec("ALTER TABLE cars ADD COLUMN color VARCHAR(20) NOT NULL DEFAULT 'Silver' AFTER fuel");}
 $server->exec("CREATE TABLE IF NOT EXISTS inquiries(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id INT UNSIGNED NOT NULL,car_id INT UNSIGNED NOT NULL,message TEXT NOT NULL,status ENUM('pending','completed') NOT NULL DEFAULT 'pending',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(car_id) REFERENCES cars(id) ON DELETE CASCADE) ENGINE=InnoDB");
 $adminEmail='admin@autoylli.com';$st=$server->prepare('SELECT id FROM users WHERE email=?');$st->execute([$adminEmail]);if(!$st->fetch()){$st=$server->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'admin')");$st->execute(['Administrator',$adminEmail,password_hash('AutoYlli2025!',PASSWORD_DEFAULT)]);}
 $photoMap=[
  'C-Class 220d'=>['White','photo-1618843479313-40f8afb4b4d8'],
  'E-Class 220d'=>['Black','photo-1563720223185-11003d516935'],
  'GLC 300'=>['Blue','photo-1533473359331-0135ef1b58bf'],
  '320d M Sport'=>['White','photo-1555215695-3004980ad54e'],
  'X5 xDrive30d'=>['Black','photo-1556189250-72ba954cfc2b'],
  '520d Luxury'=>['Blue','photo-1571607388263-1044f9ea01dd'],
  'A6 40 TDI'=>['Black','photo-1606664515524-ed2f786a0bd6'],
  'Q5 40 TDI quattro'=>['White','photo-1549317661-bd32c8ce0db2'],
  'A4 35 TDI'=>['Red','photo-1552519507-da3b142c6e3d'],
  'Golf 8 2.0 TDI'=>['Red','photo-1542362567-b07e54358753'],
  'Octavia 2.0 TDI'=>['White','photo-1485463611174-f302f6a5c1c9'],
  'Tiguan 2.0 TDI'=>['Yellow','photo-1494976388531-d1058494cdd8'],
 ];
 $updateCar=$server->prepare('UPDATE cars SET color=?,image_url=? WHERE model=?');
 foreach($photoMap as $model=>[$color,$photo]){$updateCar->execute([$color,'https://images.unsplash.com/'.$photo.'?auto=format&fit=crop&w=1100&q=85',$model]);}
 $n=(int)$server->query('SELECT COUNT(*) FROM cars')->fetchColumn();
 if($n===0){$cars=[
 ['Mercedes-Benz','C-Class 220d',2021,28900,68000,'Automatik','Diesel','photo-1618843479313-40f8afb4b4d8'],['Mercedes-Benz','E-Class 220d',2022,42900,45000,'Automatik','Diesel','photo-1618843479313-40f8afb4b4d8'],['Mercedes-Benz','GLC 300',2021,39900,57000,'Automatik','Benzinë','photo-1618843479313-40f8afb4b4d8'],['BMW','320d M Sport',2022,34500,52000,'Automatik','Diesel','photo-1555215695-3004980ad54e'],['BMW','X5 xDrive30d',2020,52900,76000,'Automatik','Diesel','photo-1555215695-3004980ad54e'],['BMW','520d Luxury',2021,38900,61000,'Automatik','Diesel','photo-1555215695-3004980ad54e'],['Audi','A6 40 TDI',2021,36900,59000,'Automatik','Diesel','photo-1606664515524-ed2f786a0bd6'],['Audi','Q5 40 TDI quattro',2022,44900,42000,'Automatik','Diesel','photo-1606664515524-ed2f786a0bd6'],['Audi','A4 35 TDI',2020,27900,72000,'Automatik','Diesel','photo-1606664515524-ed2f786a0bd6'],['Volkswagen','Golf 8 2.0 TDI',2022,23900,49000,'Automatik','Diesel','photo-1541899481282-d53bffe3c35d'],['Škoda','Octavia 2.0 TDI',2022,24900,47000,'Automatik','Diesel','photo-1605559424843-9e4c228bf1c2'],['Volkswagen','Tiguan 2.0 TDI',2021,31900,63000,'Automatik','Diesel','photo-1541899481282-d53bffe3c35d']];
 $ins=$server->prepare('INSERT INTO cars(brand,model,year,price,mileage,transmission,fuel,image_url,description,featured) VALUES(?,?,?,?,?,?,?,?,?,?)');foreach($cars as $i=>$c){$img='https://images.unsplash.com/'.$c[7].'?auto=format&fit=crop&w=1000&q=82';$ins->execute([$c[0],$c[1],$c[2],$c[3],$c[4],$c[5],$c[6],$img,'Automjet i përzgjedhur dhe i kontrolluar nga ekipi i Auto-Ylli. Në gjendje shumë të mirë, me dokumentacion të rregullt dhe gati për pronarin e ri.',$i===0?1:0]);}}
 $done=true;
} catch(Throwable $ex) {$error=$ex->getMessage();}
?><!doctype html><html lang="sq"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Instalimi · Auto-Ylli</title><link rel="stylesheet" href="assets/style.css"></head><body><section class="setup-screen"><div class="setup-box"><a class="brand" href="index.php"><span class="brand-mark">AY</span><span>AUTO<span class="accent">·</span>YLLI<small>PREMIUM AUTOMOTIVE</small></span></a><?php if($done): ?><div class="eyebrow"><span class="eyebrow-line"></span>GATI PËR PËRDORIM</div><h1>Instalimi <span class="serif">përfundoi.</span></h1><p>Databaza u krijua, 12 vetura u shtuan dhe paneli është gati.</p><div class="setup-creds"><span>EMAIL I ADMINISTRATORIT</span><strong>admin@autoylli.com</strong><span>FJALËKALIMI FILLESTAR</span><strong>AutoYlli2025!</strong></div><p class="setup-warning">Për siguri, ndryshoni fjalëkalimin pas hyrjes së parë. Fshini instaluesin <code>install.php</code> pasi instalimi të përfundojë.</p><a class="button button-gold" href="index.php">Hap Auto-Ylli ↗</a><?php else: ?><div class="eyebrow"><span class="eyebrow-line"></span>INSTALIMI NUK U KRYE</div><h1>Kontrolloni <span class="serif">konfigurimin.</span></h1><p><?= e($error) ?></p><p>Sigurohuni që MySQL të jetë aktiv në Laragon dhe konfigurimi i databazës në config.php të jetë i saktë.</p><?php endif; ?></div></section></body></html>
