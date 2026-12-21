<?php
/**
 * About PYM - documentation API (reached through api_bulk.php, so it adds no extra Vercel function).
 *
 *   PUBLIC (no login, read-only)
 *     ?action=about_list                 published topics + photo list
 *     ?action=about_image&id=N           serves one photo of a PUBLISHED topic
 *
 *   ADMINISTRATOR (header  X-About-Token: <ABOUT_ADMIN_TOKEN>)
 *     about_admin_check, about_save, about_publish, about_delete, about_reorder,
 *     about_image_upload (new or replace), about_image_update, about_image_delete, about_image_reorder,
 *     about_image (draft topics)
 *
 * Setup: add the environment variable ABOUT_ADMIN_TOKEN (at least 8 characters) in Vercel.
 * Tables (about_topics, about_images, about_meta) are created automatically on the first request and filled
 * once with the starter documentation from about_seed.php. The same SQL is in about_schema.sql.
 */
require_once __DIR__ . '/db.php';

const ABOUT_CATS = ['tasks', 'part-of-mass', 'serve', 'memorize'];
const ABOUT_MAX_IMG_BYTES = 3145728;   // 3 MB (Vercel request limit is 4.5 MB)
const ABOUT_MAX_IMG_PER_TOPIC = 12;
const ABOUT_MAX_PIXELS = 8000;

function about_out($ok, $msg = '', $data = null, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['success' => $ok, 'message' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function about_now() { return date('Y-m-d H:i:s'); }
function about_cut($s, $n) { $s = (string)$s; return function_exists('mb_substr') ? mb_substr($s, 0, $n, 'UTF-8') : substr($s, 0, $n); }

/* ---------- failed-login throttle (uses rate_limits when it exists, otherwise skipped) ---------- */
function about_ip() { $f = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? ''; return trim(explode(',', $f)[0]) ?: ($_SERVER['REMOTE_ADDR'] ?? 'unknown'); }
function about_fail_count($pdo) {
    try {
        $s = $pdo->prepare("SELECT COUNT(*) FROM rate_limits WHERE bucket = 'about_admin' AND rkey = ? AND hit_at > ?");
        $s->execute([about_cut(about_ip(), 150), time() - 600]);
        return (int)$s->fetchColumn();
    } catch (Throwable $e) { return 0; }
}
function about_fail_hit($pdo) {
    try {
        $nid = (int)$pdo->query("SELECT COALESCE(MAX(id),0) FROM rate_limits")->fetchColumn() + 1;
        $pdo->prepare("INSERT INTO rate_limits (id, bucket, rkey, hit_at) VALUES (?,?,?,?)")->execute([$nid, 'about_admin', about_cut(about_ip(), 150), time()]);
    } catch (Throwable $e) { /* table missing: skip */ }
}

/* ---------- administrator check ---------- */
function about_is_admin($pdo, $strict = false) {
    $cfg = pym_env('ABOUT_ADMIN_TOKEN');
    $given = $_SERVER['HTTP_X_ABOUT_TOKEN'] ?? '';
    if ($given === '') return false;
    if ($cfg === null || strlen($cfg) < 8) {
        if ($strict) about_out(false, 'Administrator access is not set up on the server yet (ABOUT_ADMIN_TOKEN).', null, 503);
        return false;
    }
    if (about_fail_count($pdo) >= 10) about_out(false, 'Too many attempts. Please wait a few minutes.', null, 429);
    if (hash_equals($cfg, $given)) return true;
    about_fail_hit($pdo);
    usleep(400000);
    if ($strict) about_out(false, 'That administrator key is not correct.', null, 401);
    return false;
}
function about_require_admin($pdo) {
    if (!about_is_admin($pdo, true)) about_out(false, 'Administrator sign-in required.', null, 401);
}

/* ---------- schema + one-time starter content ---------- */
function about_schema($pdo) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS about_meta (k VARCHAR(40) NOT NULL PRIMARY KEY, v VARCHAR(255) NOT NULL DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS about_topics (
        id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        category VARCHAR(30) NOT NULL,
        grp VARCHAR(120) NOT NULL DEFAULT '',
        title VARCHAR(180) NOT NULL,
        slug VARCHAR(190) NOT NULL,
        summary VARCHAR(600) NOT NULL DEFAULT '',
        content MEDIUMTEXT NULL,
        photo_hint VARCHAR(400) NOT NULL DEFAULT '',
        sort_order INT NOT NULL DEFAULT 0,
        is_published TINYINT(1) NOT NULL DEFAULT 1,
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL,
        UNIQUE KEY uq_about_slug (slug),
        KEY ix_about_cat (category, sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $img = "CREATE TABLE IF NOT EXISTS about_images (
        id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        topic_id INT NOT NULL,
        caption VARCHAR(300) NOT NULL DEFAULT '',
        sort_order INT NOT NULL DEFAULT 0,
        mime VARCHAR(40) NOT NULL,
        size_bytes INT NOT NULL DEFAULT 0,
        data MEDIUMBLOB NOT NULL,
        ver INT NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL,
        KEY ix_about_img_topic (topic_id, sort_order)%s
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    try { $pdo->exec(sprintf($img, ", CONSTRAINT fk_about_img_topic FOREIGN KEY (topic_id) REFERENCES about_topics(id) ON DELETE CASCADE")); }
    catch (Throwable $e) { $pdo->exec(sprintf($img, '')); }
}

function about_ensure($pdo) {
    try { $pdo->query("SELECT v FROM about_meta WHERE k = 'seeded'")->fetchColumn(); $has = true; }
    catch (Throwable $e) { $has = false; }
    if (!$has) { try { about_schema($pdo); } catch (Throwable $e) { error_log('PYM about schema: ' . $e->getMessage()); throw $e; } }
    $seeded = $pdo->query("SELECT COUNT(*) FROM about_meta WHERE k = 'seeded'")->fetchColumn();
    if ((int)$seeded === 0) about_seed($pdo);
    // "Tasks of PYM" starter pack (added later): inserted once, also on sites that already had About PYM
    $pk = $pdo->query("SELECT COUNT(*) FROM about_meta WHERE k = 'seed_tasks'")->fetchColumn();
    if ((int)$pk === 0) about_seed_pack($pdo, 'seed_tasks', 'about_seed_tasks.php', 'tasks');
}

function about_seed_pack($pdo, $metaKey, $file, $category) {
    try { $pdo->prepare("INSERT INTO about_meta (k, v) VALUES (?, ?)")->execute([$metaKey, about_now()]); }
    catch (Throwable $e) { return; }
    $q = $pdo->prepare("SELECT COUNT(*) FROM about_topics WHERE category = ?"); $q->execute([$category]);
    if ((int)$q->fetchColumn() > 0) return;
    $rows = require __DIR__ . '/' . $file;
    $ins = $pdo->prepare("INSERT INTO about_topics (category, grp, title, slug, summary, content, photo_hint, sort_order, is_published, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,1,?,?)");
    $n = (int)$pdo->query("SELECT COALESCE(MAX(sort_order),0) FROM about_topics")->fetchColumn(); $now = about_now();
    foreach ($rows as $r) {
        $n += 10;
        $ins->execute([$r[0], $r[1], $r[2], about_slug($r[2], null, $pdo, 0), $r[3], $r[4], $r[5], $n, $now, $now]);
    }
}

function about_seed($pdo) {
    // claim the seed first so two simultaneous first visits cannot both insert
    try { $pdo->prepare("INSERT INTO about_meta (k, v) VALUES ('seeded', ?)")->execute([about_now()]); }
    catch (Throwable $e) { return; }
    if ((int)$pdo->query("SELECT COUNT(*) FROM about_topics")->fetchColumn() > 0) return;
    $rows = require __DIR__ . '/about_seed.php';
    $ins = $pdo->prepare("INSERT INTO about_topics (category, grp, title, slug, summary, content, photo_hint, sort_order, is_published, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,1,?,?)");
    $n = 0; $now = about_now(); $used = [];
    foreach ($rows as $r) {
        $n += 10;
        $slug = about_slug($r[2], $used);
        $used[$slug] = 1;
        $ins->execute([$r[0], $r[1], $r[2], $slug, $r[3], $r[4], $r[5], $n, $now, $now]);
    }
}

function about_slug($title, $used = null, $pdo = null, $selfId = 0) {
    $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', (string)$title) ?: (string)$title), '-'));
    if ($s === '') $s = 'topic';
    $s = substr($s, 0, 150);
    $base = $s; $i = 2;
    while (true) {
        $taken = false;
        if (is_array($used)) $taken = isset($used[$s]);
        if (!$taken && $pdo) {
            $q = $pdo->prepare("SELECT id FROM about_topics WHERE slug = ? AND id <> ?");
            $q->execute([$s, (int)$selfId]);
            $taken = (bool)$q->fetchColumn();
        }
        if (!$taken) return $s;
        $s = $base . '-' . $i++;
    }
}

/* ---------- helpers ---------- */
function about_body() {
    $raw = file_get_contents('php://input');
    $j = json_decode($raw ?: '', true);
    return is_array($j) ? $j : [];
}
function about_topic_row($pdo, $id) {
    $q = $pdo->prepare("SELECT id, category, grp, title, slug, summary, content, photo_hint, sort_order, is_published, updated_at FROM about_topics WHERE id = ?");
    $q->execute([(int)$id]);
    $r = $q->fetch();
    if (!$r) return null;
    $r['id'] = (int)$r['id']; $r['sort_order'] = (int)$r['sort_order']; $r['is_published'] = (int)$r['is_published'];
    return $r;
}
function about_images_of($pdo, $ids) {
    $out = [];
    if (!$ids) return $out;
    $in = implode(',', array_map('intval', $ids));
    $q = $pdo->query("SELECT id, topic_id, caption, sort_order, ver FROM about_images WHERE topic_id IN ($in) ORDER BY topic_id, sort_order, id");
    foreach ($q as $im) {
        $out[(int)$im['topic_id']][] = ['id' => (int)$im['id'], 'caption' => $im['caption'], 'ver' => (int)$im['ver']];
    }
    return $out;
}

/* ====================================================================================== */
try { $pdo = pym_connect(); about_ensure($pdo); }
catch (Throwable $e) {
    error_log('PYM about: ' . $e->getMessage());
    about_out(false, 'About PYM could not be loaded right now.', null, 500);
}

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

/* ---------------- public list ---------------- */
if ($action === 'about_list') {
    $admin = about_is_admin($pdo, false);
    $sql = "SELECT id, category, grp, title, slug, summary, content, photo_hint, sort_order, is_published FROM about_topics"
         . ($admin ? "" : " WHERE is_published = 1") . " ORDER BY sort_order, id";
    $topics = []; $ids = [];
    foreach ($pdo->query($sql) as $r) {
        $r['id'] = (int)$r['id']; $r['sort_order'] = (int)$r['sort_order']; $r['is_published'] = (int)$r['is_published'];
        if (!$admin) unset($r['photo_hint']);
        $topics[] = $r; $ids[] = $r['id'];
    }
    $imgs = about_images_of($pdo, $ids);
    foreach ($topics as &$t) $t['images'] = $imgs[$t['id']] ?? [];
    unset($t);
    if (!$admin) header_remove('Cache-Control');
    http_response_code(200);
    header('Content-Type: application/json; charset=utf-8');
    header(($admin || isset($_GET['a'])) ? 'Cache-Control: no-store' : 'Cache-Control: public, max-age=0, s-maxage=30, stale-while-revalidate=120');
    header('Vary: X-About-Token');
    echo json_encode(['success' => true, 'message' => '', 'data' => ['admin' => $admin, 'topics' => $topics]], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

/* ---------------- photo ---------------- */
if ($action === 'about_image') {
    $id = (int)($_GET['id'] ?? 0);
    $q = $pdo->prepare("SELECT i.mime, i.data, i.ver, t.is_published FROM about_images i JOIN about_topics t ON t.id = i.topic_id WHERE i.id = ?");
    $q->execute([$id]);
    $r = $q->fetch();
    if (!$r) { http_response_code(404); header('Content-Type: text/plain'); echo 'Not found'; exit; }
    if (!(int)$r['is_published'] && !about_is_admin($pdo, false)) { http_response_code(404); header('Content-Type: text/plain'); echo 'Not found'; exit; }
    header('Content-Type: ' . $r['mime']);
    header('X-Content-Type-Options: nosniff');
    header('Content-Security-Policy: default-src \'none\'; sandbox');
    header((int)$r['is_published'] ? 'Cache-Control: public, max-age=31536000, immutable' : 'Cache-Control: private, no-store');
    header('Content-Length: ' . strlen($r['data']));
    echo $r['data'];
    exit;
}

/* ---------------- everything below needs the administrator key and POST ---------------- */
if ($method !== 'POST') about_out(false, 'Unknown action.', null, 404);
about_require_admin($pdo);

if ($action === 'about_admin_check') about_out(true, 'OK', ['admin' => true]);

/* ----- save (create or edit) ----- */
if ($action === 'about_save') {
    $b = about_body();
    $id = (int)($b['id'] ?? 0);
    $cat = (string)($b['category'] ?? '');
    $grp = trim(about_cut($b['grp'] ?? '', 120));
    $title = trim(about_cut($b['title'] ?? '', 180));
    $summary = trim(about_cut($b['summary'] ?? '', 600));
    $content = about_cut($b['content'] ?? '', 60000);
    $hint = trim(about_cut($b['photo_hint'] ?? '', 400));
    $pub = !empty($b['is_published']) ? 1 : 0;
    if (!in_array($cat, ABOUT_CATS, true)) about_out(false, 'Choose a category.', null, 422);
    if ($title === '') about_out(false, 'A title is required.', null, 422);
    if ($grp === '') about_out(false, 'A topic group is required (for example: Introductory Rites).', null, 422);
    $now = about_now();
    if ($id > 0) {
        $old = about_topic_row($pdo, $id);
        if (!$old) about_out(false, 'Topic not found.', null, 404);
        $slug = ($old['title'] === $title) ? $old['slug'] : about_slug($title, null, $pdo, $id);
        $pdo->prepare("UPDATE about_topics SET category=?, grp=?, title=?, slug=?, summary=?, content=?, photo_hint=?, is_published=?, updated_at=? WHERE id=?")
            ->execute([$cat, $grp, $title, $slug, $summary, $content, $hint, $pub, $now, $id]);
    } else {
        $slug = about_slug($title, null, $pdo, 0);
        $max = (int)$pdo->query("SELECT COALESCE(MAX(sort_order),0) FROM about_topics")->fetchColumn();
        $pdo->prepare("INSERT INTO about_topics (category, grp, title, slug, summary, content, photo_hint, sort_order, is_published, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)")
            ->execute([$cat, $grp, $title, $slug, $summary, $content, $hint, $max + 10, $pub, $now, $now]);
        $id = (int)$pdo->lastInsertId();
        if ($id === 0) { $q = $pdo->prepare("SELECT id FROM about_topics WHERE slug = ?"); $q->execute([$slug]); $id = (int)$q->fetchColumn(); }
    }
    about_out(true, 'Saved.', about_topic_row($pdo, $id));
}

if ($action === 'about_publish') {
    $b = about_body();
    $pdo->prepare("UPDATE about_topics SET is_published = ?, updated_at = ? WHERE id = ?")->execute([!empty($b['published']) ? 1 : 0, about_now(), (int)($b['id'] ?? 0)]);
    about_out(true, 'Updated.');
}

if ($action === 'about_delete') {
    $b = about_body();
    $id = (int)($b['id'] ?? 0);
    $pdo->prepare("DELETE FROM about_images WHERE topic_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM about_topics WHERE id = ?")->execute([$id]);
    about_out(true, 'Deleted.');
}

if ($action === 'about_reorder') {
    $b = about_body();
    $ids = array_values(array_filter(array_map('intval', (array)($b['ids'] ?? []))));
    if (!$ids) about_out(false, 'Nothing to reorder.', null, 422);
    // keep the used sort values, hand them out again in the new order (other categories are not touched)
    $in = implode(',', $ids);
    $vals = $pdo->query("SELECT sort_order FROM about_topics WHERE id IN ($in) ORDER BY sort_order, id")->fetchAll(PDO::FETCH_COLUMN);
    if (count($vals) !== count($ids)) about_out(false, 'Some topics were not found.', null, 422);
    $vals = array_map('intval', $vals);
    for ($i = 1; $i < count($vals); $i++) if ($vals[$i] <= $vals[$i - 1]) $vals[$i] = $vals[$i - 1] + 1;
    $u = $pdo->prepare("UPDATE about_topics SET sort_order = ? WHERE id = ?");
    // two passes avoid any transient duplicate; sort_order is not unique so one pass is enough
    foreach ($ids as $i => $tid) $u->execute([$vals[$i], $tid]);
    about_out(true, 'Order saved.');
}

/* ----- photos ----- */
if ($action === 'about_image_upload') {
    $tid = (int)($_POST['topic_id'] ?? 0);
    $imgId = (int)($_POST['id'] ?? 0);           // set = replace this photo
    $caption = trim(about_cut($_POST['caption'] ?? '', 300));
    if (!isset($_FILES['file']) || !is_array($_FILES['file']) || ($_FILES['file']['error'] ?? 4) !== UPLOAD_ERR_OK) {
        $code = $_FILES['file']['error'] ?? 4;
        about_out(false, in_array($code, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) ? 'The photo is too large (maximum 3 MB).' : 'No photo was received.', null, 422);
    }
    $f = $_FILES['file'];
    if (!is_uploaded_file($f['tmp_name'])) about_out(false, 'Invalid upload.', null, 422);
    if ($f['size'] > ABOUT_MAX_IMG_BYTES) about_out(false, 'The photo is too large (maximum 3 MB).', null, 422);
    $bin = file_get_contents($f['tmp_name']);
    $info = @getimagesizefromstring($bin);
    $okMime = ['image/jpeg' => 1, 'image/png' => 1, 'image/webp' => 1];
    $mime = $info['mime'] ?? '';
    if (function_exists('finfo_open')) { $fi = finfo_open(FILEINFO_MIME_TYPE); $m2 = finfo_buffer($fi, $bin); if ($m2) $mime = $m2; }
    if (!$info || !isset($okMime[$mime])) about_out(false, 'Only JPG, PNG or WebP photos are allowed.', null, 422);
    if ($info[0] > ABOUT_MAX_PIXELS || $info[1] > ABOUT_MAX_PIXELS || $info[0] < 100 || $info[1] < 100) about_out(false, 'The photo dimensions are not accepted.', null, 422);
    $now = about_now(); $ver = time();
    if ($imgId > 0) {
        $q = $pdo->prepare("SELECT topic_id FROM about_images WHERE id = ?"); $q->execute([$imgId]);
        if (!$q->fetchColumn()) about_out(false, 'Photo not found.', null, 404);
        $pdo->prepare("UPDATE about_images SET mime=?, size_bytes=?, data=?, ver=? WHERE id=?")->execute([$mime, strlen($bin), $bin, $ver, $imgId]);
        about_out(true, 'Photo replaced.', ['id' => $imgId, 'ver' => $ver]);
    }
    if (!about_topic_row($pdo, $tid)) about_out(false, 'Save the topic first, then add photos.', null, 404);
    $c = $pdo->prepare("SELECT COUNT(*), COALESCE(MAX(sort_order),0) FROM about_images WHERE topic_id = ?"); $c->execute([$tid]);
    [$cnt, $mx] = $c->fetch(PDO::FETCH_NUM);
    if ((int)$cnt >= ABOUT_MAX_IMG_PER_TOPIC) about_out(false, 'A topic can have up to ' . ABOUT_MAX_IMG_PER_TOPIC . ' photos.', null, 422);
    $pdo->prepare("INSERT INTO about_images (topic_id, caption, sort_order, mime, size_bytes, data, ver, created_at) VALUES (?,?,?,?,?,?,?,?)")
        ->execute([$tid, $caption, (int)$mx + 10, $mime, strlen($bin), $bin, $ver, $now]);
    about_out(true, 'Photo added.', ['id' => (int)$pdo->lastInsertId(), 'ver' => $ver]);
}

if ($action === 'about_image_update') {
    $b = about_body();
    $pdo->prepare("UPDATE about_images SET caption = ? WHERE id = ?")->execute([trim(about_cut($b['caption'] ?? '', 300)), (int)($b['id'] ?? 0)]);
    about_out(true, 'Caption saved.');
}

if ($action === 'about_image_delete') {
    $b = about_body();
    $pdo->prepare("DELETE FROM about_images WHERE id = ?")->execute([(int)($b['id'] ?? 0)]);
    about_out(true, 'Photo removed.');
}

if ($action === 'about_image_reorder') {
    $b = about_body();
    $tid = (int)($b['topic_id'] ?? 0);
    $u = $pdo->prepare("UPDATE about_images SET sort_order = ? WHERE id = ? AND topic_id = ?");
    foreach (array_values(array_map('intval', (array)($b['ids'] ?? []))) as $i => $iid) $u->execute([($i + 1) * 10, $iid, $tid]);
    about_out(true, 'Order saved.');
}

about_out(false, 'Unknown action.', null, 404);
