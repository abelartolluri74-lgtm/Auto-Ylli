<?php
require __DIR__.'/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'status') {
        $status = $_POST['status'] === 'completed' ? 'completed' : 'pending';
        $st = db()->prepare('UPDATE inquiries SET status=? WHERE id=?');
        $st->execute([$status, (int)$_POST['id']]);
        flash('Statusi i kërkesës u përditësua.');
    } elseif ($action === 'delete_car') {
        $st = db()->prepare("UPDATE cars SET status='sold' WHERE id=?");
        $st->execute([(int)$_POST['id']]);
        flash('Vetura u shënua si e shitur.');
    } elseif ($action === 'add_car') {
        $fields = ['brand','model','year','price','mileage','transmission','fuel','color','description'];
        $values = [];
        foreach ($fields as $field) {
            $values[$field] = trim((string)($_POST[$field] ?? ''));
        }

        $year = filter_var($values['year'], FILTER_VALIDATE_INT);
        $price = filter_var($values['price'], FILTER_VALIDATE_FLOAT);
        $mileage = filter_var($values['mileage'], FILTER_VALIDATE_INT);
        $photo = $_FILES['photo'] ?? null;
        $imageUrl = '';

        if (is_array($photo) && isset($photo['error']) && $photo['error'] === UPLOAD_ERR_OK) {
            $maxSize = 5 * 1024 * 1024;
            $imageInfo = @getimagesize($photo['tmp_name']);
            $allowedTypes = [
                IMAGETYPE_JPEG => 'jpg',
                IMAGETYPE_PNG => 'png',
                IMAGETYPE_WEBP => 'webp',
            ];

            if ($photo['size'] > $maxSize || $imageInfo === false
                || !isset($allowedTypes[$imageInfo[2]])) {
                flash('Fotoja duhet të jetë JPG, PNG ose WEBP dhe maksimalisht 5 MB.', 'error');
            } else {
                $uploadDir = __DIR__.'/assets/uploads';
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                    flash('Dosja për fotot nuk mund të krijohet në server.', 'error');
                } else {
                    $extension = $allowedTypes[$imageInfo[2]];
                    $filename = 'car-'.bin2hex(random_bytes(12)).'.'.$extension;
                    if (!move_uploaded_file($photo['tmp_name'], $uploadDir.'/'.$filename)) {
                        flash('Ngarkimi i fotos dështoi.', 'error');
                    } else {
                        $imageUrl = 'assets/uploads/'.$filename;
                    }
                }
            }
        } elseif (is_array($photo) && isset($photo['error']) && $photo['error'] !== UPLOAD_ERR_NO_FILE) {
            flash('Ngarkimi i fotos dështoi.', 'error');
        } else {
            flash('Zgjidhni një foto për veturën.', 'error');
        }

        if ($values['brand'] === '' || $values['model'] === '' || $values['transmission'] === ''
            || $values['fuel'] === '' || $imageUrl === ''
            || $year === false || $year < 1900 || $year > (int)date('Y') + 1
            || $price === false || $price < 0
            || $mileage === false || $mileage < 0) {
            if ($imageUrl === '' && ($values['brand'] !== '' || $values['model'] !== '')) {
                // The photo validation above already explains the upload error.
            } elseif ($values['brand'] === '' || $values['model'] === '' || $values['transmission'] === ''
                || $values['fuel'] === '' || $year === false || $year < 1900
                || $year > (int)date('Y') + 1 || $price === false || $price < 0
                || $mileage === false || $mileage < 0) {
                flash('Plotësoni të gjitha të dhënat saktë.', 'error');
            }
        } else {
            $st = db()->prepare(
                "INSERT INTO cars
                    (brand,model,year,price,mileage,transmission,fuel,color,image_url,description,status,featured)
                 VALUES
                    (?,?,?,?,?,?,?,?,?,?,'available',?)"
            );
            $st->execute([
                $values['brand'],
                $values['model'],
                $year,
                $price,
                $mileage,
                $values['transmission'],
                $values['fuel'],
                $values['color'] ?: 'Silver',
                $imageUrl,
                $values['description'],
                isset($_POST['featured']) ? 1 : 0,
            ]);
            flash('Vetura u shtua në koleksion.');
        }
    }

    redirect('admin.php'.(($_POST['tab'] ?? '') === 'cars' ? '?tab=cars' : ''));
}

$cars = db()->query('SELECT * FROM cars ORDER BY created_at DESC')->fetchAll();
$users = db()->query(
    "SELECT u.id,u.name,u.email,u.created_at,COUNT(i.id) inquiries
     FROM users u
     LEFT JOIN inquiries i ON i.user_id=u.id
     WHERE u.role='user'
     GROUP BY u.id
     ORDER BY u.created_at DESC"
)->fetchAll();
$inquiries = db()->query(
    'SELECT i.*,u.name,u.email,c.brand,c.model
     FROM inquiries i
     JOIN users u ON u.id=i.user_id
     JOIN cars c ON c.id=i.car_id
     ORDER BY i.created_at DESC'
)->fetchAll();

$pageTitle = 'Administrimi';
require __DIR__.'/includes/header.php';
$tab = $_GET['tab'] ?? 'overview';
?>

<section class="dashboard-page admin-page">
    <div class="dash-head">
        <div>
            <div class="eyebrow"><span class="eyebrow-line"></span>PANELI I ADMINISTRATORIT</div>
            <h1>Kontrolli i <span class="serif">Auto-Ylli.</span></h1>
            <p>Përshëndetje, <?= e(user()['name']) ?>. Menaxhoni veturat, kërkesat dhe klientët.</p>
        </div>
        <span class="admin-pill">✦ ADMIN</span>
    </div>

    <div class="dash-stats">
        <div><span>VETURA NË KOLEKSION</span><strong><?= count(array_filter($cars, fn($c) => $c['status'] === 'available')) ?></strong><small>Automjete aktive</small></div>
        <div><span>KËRKESA PËR PËRGJIGJE</span><strong><?= count(array_filter($inquiries, fn($i) => $i['status'] === 'pending')) ?></strong><small>Kërkesa të reja</small></div>
        <div><span>KLIENTË TË REGJISTRUAR</span><strong><?= count($users) ?></strong><small>Përdorues aktivë</small></div>
        <div><span>VETURA TË SHITURA</span><strong><?= count(array_filter($cars, fn($c) => $c['status'] === 'sold')) ?></strong><small>Nga koleksioni ynë</small></div>
    </div>

    <div class="admin-tabs">
        <a class="<?= $tab === 'overview' ? 'selected' : '' ?>" href="admin.php">Përmbledhje</a>
        <a class="<?= $tab === 'cars' ? 'selected' : '' ?>" href="admin.php?tab=cars">Veturat <span><?= count($cars) ?></span></a>
        <a class="<?= $tab === 'requests' ? 'selected' : '' ?>" href="admin.php?tab=requests">Kërkesat <span><?= count($inquiries) ?></span></a>
        <a class="<?= $tab === 'users' ? 'selected' : '' ?>" href="admin.php?tab=users">Përdoruesit <span><?= count($users) ?></span></a>
    </div>

    <?php if ($tab === 'cars'): ?>
    <div class="admin-content">
        <div class="dash-section-title">
            <div>
                <div class="eyebrow"><span class="eyebrow-line"></span>INVENTARI</div>
                <h2>Menaxho <span class="serif">veturat.</span></h2>
            </div>
        </div>

        <details class="add-car">
            <summary>+ Shto veturë të re</summary>
            <form method="post" class="car-form" enctype="multipart/form-data">
                <input type="hidden" name="_csrf" value="<?= e(csrf()) ?>">
                <input type="hidden" name="action" value="add_car">
                <input type="hidden" name="tab" value="cars">

                <label>Markat<input name="brand" required maxlength="80"></label>
                <label>Modeli<input name="model" required maxlength="120"></label>
                <label>Viti<input name="year" type="number" required min="1900" max="<?= (int)date('Y') + 1 ?>"></label>
                <label>Çmimi (€)<input name="price" type="number" required min="0" step="0.01"></label>
                <label>Kilometra<input name="mileage" type="number" required min="0" step="1"></label>
                <label>Transmisioni
                    <select name="transmission" required>
                        <option value="">Zgjidhni</option>
                        <option>Automatik</option>
                        <option>Manual</option>
                        <option>Hibrid</option>
                    </select>
                </label>
                <label>Karburanti
                    <select name="fuel" required>
                        <option value="">Zgjidhni</option>
                        <option>Diesel</option>
                        <option>Benzinë</option>
                        <option>Elektrike</option>
                        <option>Hibrid</option>
                    </select>
                </label>
                <label>Ngjyra
                    <select name="color" required>
                        <option value="White">White</option>
                        <option value="Blue">Blue</option>
                        <option value="Black">Black</option>
                        <option value="Red">Red</option>
                        <option value="Yellow">Yellow</option>
                        <option value="Silver" selected>Silver</option>
                    </select>
                </label>
                <label>Fotoja e veturës<input name="photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required></label>
                <label><input type="checkbox" name="featured" value="1"> Shfaq si veturë të veçantë</label>
                <label class="full-field">Përshkrimi<textarea name="description" rows="3"></textarea></label>
                <button class="button button-gold">Ruaj veturën →</button>
            </form>
        </details>

        <div class="table-wrap">
            <table>
                <thead><tr><th>VETURA</th><th>VITI</th><th>NGJYRA</th><th>ÇMIMI</th><th>STATUSI</th><th>VEPRIM</th></tr></thead>
                <tbody>
                <?php foreach ($cars as $c): ?>
                    <tr>
                        <td><strong><?= e($c['brand'].' '.$c['model']) ?></strong><?php if ((int)$c['featured'] === 1): ?><small class="table-sub">Vetura e veçantë</small><?php endif; ?></td>
                        <td><?= (int)$c['year'] ?></td>
                        <td><?= e($c['color'] ?: 'Silver') ?></td>
                        <td><?= money($c['price']) ?></td>
                        <td><span class="status-dot <?= $c['status'] === 'available' ? '' : 'muted' ?>">● <?= $c['status'] === 'available' ? 'Në dispozicion' : 'E shitur' ?></span></td>
                        <td>
                            <?php if ($c['status'] === 'available'): ?>
                            <form method="post" onsubmit="return confirm('Shëno këtë veturë si të shitur?')">
                                <input type="hidden" name="_csrf" value="<?= e(csrf()) ?>">
                                <input type="hidden" name="action" value="delete_car">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <input type="hidden" name="tab" value="cars">
                                <button class="table-action">Shëno të shitur</button>
                            </form>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php elseif ($tab === 'users'): ?>
    <div class="admin-content">
        <div class="dash-section-title"><div><div class="eyebrow"><span class="eyebrow-line"></span>KLIENTËT</div><h2>Përdoruesit e <span class="serif">regjistruar.</span></h2></div></div>
        <div class="table-wrap"><table><thead><tr><th>EMRI</th><th>EMAIL</th><th>KËRKESA</th><th>REGJISTRUAR</th></tr></thead><tbody>
        <?php foreach ($users as $u): ?><tr><td><strong><?= e($u['name']) ?></strong></td><td><?= e($u['email']) ?></td><td><?= (int)$u['inquiries'] ?></td><td><?= date('d.m.Y', strtotime($u['created_at'])) ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </div>

    <?php elseif ($tab === 'requests'): ?>
    <div class="admin-content">
        <div class="dash-section-title"><div><div class="eyebrow"><span class="eyebrow-line"></span>KONTAKTET NGA KLIENTËT</div><h2>Kërkesat e <span class="serif">fundit.</span></h2></div></div>
        <div class="table-wrap"><table><thead><tr><th>KLIENTI</th><th>VETURA</th><th>DATA</th><th>STATUSI</th><th>VEPRIM</th></tr></thead><tbody>
        <?php foreach ($inquiries as $i): ?>
            <tr>
                <td><strong><?= e($i['name']) ?></strong><small class="table-sub"><?= e($i['email']) ?></small></td>
                <td><?= e($i['brand'].' '.$i['model']) ?></td>
                <td><?= date('d.m.Y', strtotime($i['created_at'])) ?></td>
                <td><span class="status-dot <?= $i['status'] === 'pending' ? '' : 'muted' ?>">● <?= $i['status'] === 'pending' ? 'Në shqyrtim' : 'Përfunduar' ?></span></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="_csrf" value="<?= e(csrf()) ?>">
                        <input type="hidden" name="action" value="status">
                        <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
                        <input type="hidden" name="tab" value="requests">
                        <input type="hidden" name="status" value="<?= $i['status'] === 'pending' ? 'completed' : 'pending' ?>">
                        <button class="table-action"><?= $i['status'] === 'pending' ? 'Përfundo' : 'Rihap' ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody></table></div>
    </div>

    <?php else: ?>
    <div class="admin-content">
        <div class="dash-section-title"><div><div class="eyebrow"><span class="eyebrow-line"></span>PUNËT E FUNDIT</div><h2>Pasqyra <span class="serif">e aktivitetit.</span></h2></div></div>
        <div class="overview-grid">
            <div class="overview-card">
                <div class="overview-card-head"><h3>Kërkesat e fundit</h3><a href="admin.php?tab=requests">Shiko të gjitha →</a></div>
                <?php foreach (array_slice($inquiries, 0, 5) as $i): ?>
                    <div class="overview-row"><span class="overview-avatar"><?= e(mb_strtoupper(mb_substr($i['name'], 0, 1))) ?></span><span><strong><?= e($i['name']) ?></strong><small><?= e($i['brand'].' '.$i['model']) ?></small></span><span class="status-dot <?= $i['status'] === 'pending' ? '' : 'muted' ?>">● <?= $i['status'] === 'pending' ? 'E re' : 'Mbyllur' ?></span></div>
                <?php endforeach; ?>
                <?php if (!$inquiries): ?><p class="muted-text">Kërkesat nga klientët do të shfaqen këtu.</p><?php endif; ?>
            </div>
            <div class="overview-card">
                <div class="overview-card-head"><h3>Veturat në dispozicion</h3><a href="admin.php?tab=cars">Menaxho →</a></div>
                <?php foreach (array_slice(array_filter($cars, fn($c) => $c['status'] === 'available'), 0, 6) as $c): ?>
                    <div class="overview-car"><span><strong><?= e($c['brand'].' '.$c['model']) ?></strong><small><?= (int)$c['year'] ?> · <?= e($c['transmission']) ?></small></span><strong><?= money($c['price']) ?></strong></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</section>

<?php require __DIR__.'/includes/footer.php'; ?>
