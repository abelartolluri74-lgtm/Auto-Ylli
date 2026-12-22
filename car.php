<?php
require __DIR__.'/config.php';
$id=max(0,(int)($_GET['id']??0));
$st=db()->prepare('SELECT * FROM cars WHERE id=?');$st->execute([$id]);$car=$st->fetch();
if(!$car){http_response_code(404);$pageTitle='Vetura nuk u gjet';require __DIR__.'/includes/header.php';echo '<section class="empty-page"><h1>Vetura nuk u gjet.</h1><a href="index.php">Kthehu te koleksioni →</a></section>';require __DIR__.'/includes/footer.php';exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){require_login();verify_csrf();$st=db()->prepare('INSERT INTO inquiries(user_id,car_id,message) VALUES(?,?,?)');$st->execute([user()['id'],$id,trim($_POST['message']??'Përshëndetje, dëshiroj më shumë informata për këtë veturë.')]);flash('Kërkesa juaj u dërgua. Ekipi ynë do t’ju kontaktojë së shpejti.');redirect('car.php?id='.$id);}
$pageTitle=$car['brand'].' '.$car['model'];$paint=car_color_info($car);$shape=preg_match('/x5|q5|glc|tiguan/i',$car['model'])?'suv':'sedan';require __DIR__.'/includes/header.php'; ?>
<section class="detail-page">
 <a class="back-home" href="index.php">← Kthehu te koleksioni</a>
 <div class="detail-layout">
  <div class="vehicle-showcase">
   <div class="car3d-stage detail-stage" data-car3d data-shape="<?= e($shape) ?>" data-paint="<?= e($paint['hex']) ?>" data-color-name="<?= e($paint['label']) ?>" aria-label="Pamje 3D interaktive e veturës">
    <div class="stage-light"></div><div class="stage-grid"></div><div class="stage-platform"></div>
    <div class="car3d-model"><div class="car3d-shadow"></div><div class="car3d-body">
     <div class="car3d-side side-far"></div><div class="car3d-side side-near"></div><div class="car3d-cabin cabin-far"></div><div class="car3d-cabin cabin-near"><i></i><i></i></div>
     <div class="car3d-wheel wheel-far-front"><i></i></div><div class="car3d-wheel wheel-far-rear"><i></i></div><div class="car3d-wheel wheel-near-front"><i></i></div><div class="car3d-wheel wheel-near-rear"><i></i></div>
     <div class="car3d-light light-front"></div><div class="car3d-light light-rear"></div><div class="car3d-grille"></div>
    </div></div>
    <span class="stage-label"><i></i> PAMJE 3D · <?= e(strtoupper($car['brand'].' '.$car['model'])) ?></span><span class="stage-hint">Tërhiqe veturën për ta rrotulluar · rrota e mausit për zoom</span>
    <div class="stage-tools"><button type="button" class="stage-reset" data-reset-view title="Rivendos pamjen">↺</button><button type="button" class="stage-photo" data-photo-toggle>Shiko foton ↗</button></div>
    <div class="paint-picker" aria-label="Zgjidh ngjyrën"><span class="paint-label">NGJYRA <b data-color-label><?= e($paint['label']) ?></b></span><?php foreach(['White'=>'#f0f1ed','Blue'=>'#315b8e','Black'=>'#202226','Red'=>'#a92d33','Yellow'=>'#d2aa35','Silver'=>'#9ca3a8'] as $name=>$hex): ?><button type="button" class="paint-swatch <?= $name===$paint['label']?'selected':'' ?>" style="--swatch:<?= e($hex) ?>" data-paint="<?= e($hex) ?>" data-name="<?= e($name) ?>" aria-label="<?= e($name) ?>"></button><?php endforeach; ?></div>
   </div>
   <div class="reference-photo" data-reference-photo><img src="<?= e(car_photo_url($car)) ?>" alt="Foto e <?= e($car['brand'].' '.$car['model']) ?>"><span>FOTO REFERUESE · <?= e($paint['label']) ?></span></div>
  </div>
  <div class="detail-info"><div class="eyebrow"><span class="eyebrow-line"></span>VETURË E VERIFIKUAR</div><span class="car-brand"><?= e($car['brand']) ?></span><h1><?= e($car['model']) ?></h1><div class="detail-price"><?= money($car['price']) ?></div><div class="detail-specs"><div><small>VITI</small><strong><?= (int)$car['year'] ?></strong></div><div><small>KILOMETRA</small><strong><?= number_format((int)$car['mileage'],0,',','.') ?> km</strong></div><div><small>TRANSMISIONI</small><strong><?= e($car['transmission']) ?></strong></div><div><small>KARBURANTI</small><strong><?= e($car['fuel']) ?></strong></div></div><p><?= e($car['description']) ?></p><?php if(user()): ?><form method="post"><input type="hidden" name="_csrf" value="<?= e(csrf()) ?>"><button class="button button-gold auth-submit">Dërgo kërkesë për këtë veturë <span>↗</span></button></form><?php else: ?><a class="button button-gold auth-submit" href="login.php">Hyni për të dërguar kërkesë <span>↗</span></a><?php endif; ?><p class="detail-contact">Na telefononi: <a href="tel:+38344123456">+383 44 123 456</a></p></div>
 </div>
</section><?php require __DIR__.'/includes/footer.php'; ?>
