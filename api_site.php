<?php
/**
 * Public, read-only feed for the MQAP PYM website (no login).
 * Reached through api_bulk.php (?action=site_upcoming) so it does not use an extra Vercel function.
 * Exposes ONLY: title, date, time, place and category of upcoming events + the weekly Normal Serve slots.
 * No names, no attendance, no leaders, no cancellation reasons.
 */
if (is_file(__DIR__ . '/config.php')) {
    // Inside the attendance system project
    require_once __DIR__ . '/session.php';
    header('Content-Type: application/json; charset=utf-8');
    require_once __DIR__ . '/config.php';          // sets $pdo
    require_once __DIR__ . '/security.php';        // clientIp / rlCount / rlHit
    // Anonymous visitors never keep a session / cookie, so the CDN is allowed to cache the answer.
    if (session_status() === PHP_SESSION_ACTIVE) @session_abort();
    header_remove('Set-Cookie');
} else {
    // Stand-alone MQAP PYM website project
    require_once __DIR__ . '/db.php';
    header('Content-Type: application/json; charset=utf-8');
    try { $pdo = pym_connect(); }
    catch (Throwable $e) {
        error_log('MQAP PYM database connection failed: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'The events could not be loaded right now.', 'data' => null]);
        exit;
    }
    if (!function_exists('clientIp')) {
        function clientIp() { return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown'; }
        function rlCount($pdo, $bucket, $key, $window) {
            try {
                $s = $pdo->prepare("SELECT COUNT(*) FROM rate_limits WHERE bucket = ? AND rkey = ? AND hit_at > ?");
                $s->execute([$bucket, substr($key, 0, 150), time() - $window]);
                return (int)$s->fetchColumn();
            } catch (Throwable $e) { return 0; }
        }
        function rlHit($pdo, $bucket, $key) {
            try {
                $nid = (int)$pdo->query("SELECT COALESCE(MAX(id),0) FROM rate_limits")->fetchColumn() + 1;
                $pdo->prepare("INSERT INTO rate_limits (id, bucket, rkey, hit_at) VALUES (?,?,?,?)")->execute([$nid, $bucket, substr($key, 0, 150), time()]);
            } catch (Throwable $e) { /* rate-limit table missing: skip */ }
        }
    }
}

function site_respond($ok, $msg = '', $data = null, $code = 200) {
    http_response_code($code);
    echo json_encode(['success' => $ok, 'message' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

if (rlCount($pdo, 'site', clientIp(), 60) >= 90) {
    header('Cache-Control: no-store');
    site_respond(false, 'Too many requests. Please wait a minute and try again.', null, 429);
}
rlHit($pdo, 'site', clientIp());

$today = date('Y-m-d');
$cut = static function ($s, $n) { return function_exists('mb_substr') ? mb_substr((string)$s, 0, $n) : substr((string)$s, 0, $n); };
$hm  = static function ($t) { return ($t === null || $t === '') ? null : substr((string)$t, 0, 5); };

/* =====================================================================================
   ?action=site_servers  ->  who serves at each Mass (names + role only)
   ---------------------------------------------------------------------------------
   Privacy: this is a PUBLIC page. It never returns attendance (present / absent / late),
   contact details or anything else about a person. Names are shortened to
   "First name + last initial" unless SITE_SERVERS_NAME_MODE=full is set.

   The members table, the link to each Mass and the leader flag are found automatically (see servers_lookup.php).
   To override, set SITE_SERVERS_SQL to a SELECT returning: id, first_name, last_name, role, is_leader, slot_id.
   To see what was detected, set SITE_DEBUG_TOKEN=abc and open ...?action=site_servers&debug=abc
   ===================================================================================== */
if (($_GET['action'] ?? '') === 'site_servers') {
    $nameMode = strtolower((string)(getenv('SITE_SERVERS_NAME_MODE') ?: 'short'));
    require_once __DIR__ . '/servers_lookup.php';
    $SERVERS_SQL = null; $why = '';
    try { [$SERVERS_SQL, $why] = pym_servers_query($pdo); }
    catch (Throwable $e) { $why = 'schema lookup failed: ' . $e->getMessage(); error_log('PYM site servers (schema): ' . $e->getMessage()); }
    if ($SERVERS_SQL === null) error_log('PYM site servers: ' . $why);

    $slots = [];
    try {
        $slots = $pdo->query("SELECT id, name, dow, slot_time FROM groups_slots ORDER BY dow ASC, slot_time ASC")->fetchAll();
    } catch (Throwable $e) { error_log('PYM site servers (slots): ' . $e->getMessage()); }

    $skip = [];
    try {
        foreach ($pdo->query("SELECT slot_id, cancel_date FROM slot_cancellations")->fetchAll() as $r)
            $skip[(int)$r['slot_id'] . '|' . substr((string)$r['cancel_date'], 0, 10)] = true;
    } catch (Throwable $e) { /* table may not exist: nothing cancelled */ }

    $bySlot = [];
    try {
        foreach ($SERVERS_SQL === null ? [] : $pdo->query($SERVERS_SQL)->fetchAll() as $r) {
            $first = trim((string)($r['first_name'] ?? '')); $last = trim((string)($r['last_name'] ?? ''));
            if ($first === '' && $last === '') continue;
            $nm = ($nameMode === 'full' || $last === '')
                ? trim("$first $last")
                : $first . ' ' . (function_exists('mb_substr') ? mb_substr($last, 0, 1) : substr($last, 0, 1)) . '.';
            $bySlot[(int)$r['slot_id']][] = [
                'id' => (int)$r['id'], 'name' => $cut($nm, 80), 'role' => $cut($r['role'] ?? '', 40),
                'leader' => !empty($r['is_leader']),
            ];
        }
    } catch (Throwable $e) { error_log('PYM site servers (members): ' . $e->getMessage()); }

    $out = []; $schedule = [];
    foreach ($slots as $s) {
        $next = null;
        for ($i = 0; $i < 60; $i++) {
            $ts = strtotime("$today +$i day"); $d = date('Y-m-d', $ts);
            if ((int)date('w', $ts) === (int)$s['dow'] && !isset($skip[(int)$s['id'] . '|' . $d])) {
                if ($next === null) $next = $d;
                if ($i < 15) $schedule[] = ['date' => $d, 'slot_id' => (int)$s['id'], 'time' => $hm($s['slot_time'])];
            }
        }
        $out[] = [
            'id' => (int)$s['id'], 'name' => $cut($s['name'], 120), 'dow' => (int)$s['dow'],
            'time' => $hm($s['slot_time']), 'next_date' => $next, 'servers' => $bySlot[(int)$s['id']] ?? [],
        ];
    }
    $dbg = (($tok = getenv('SITE_DEBUG_TOKEN')) && hash_equals($tok, (string)($_GET['debug'] ?? '')));
    header($dbg ? 'Cache-Control: no-store' : 'Cache-Control: public, max-age=30, s-maxage=60, stale-while-revalidate=300');
    $payload = ['today' => $today, 'slots' => $out, 'schedule' => $schedule];
    if ($dbg) $payload['debug'] = ['detected' => $why, 'sql' => $SERVERS_SQL, 'slots_found' => count($slots), 'people_found' => array_sum(array_map('count', $bySlot))];
    site_respond(true, '', $payload);
}


/* ---- events (any row of the events table that is today or later) ---- */
$events = [];
try {
    $st = $pdo->prepare("SELECT e.id, e.title, e.event_date, e.event_time, e.location, c.name AS category
        FROM events e LEFT JOIN event_categories c ON c.id = e.category_id
        WHERE e.event_date >= ? AND e.event_date <= DATE_ADD(?, INTERVAL 180 DAY)
        ORDER BY e.event_date ASC, e.event_time ASC, e.id ASC LIMIT 40");
    $st->execute([$today, $today]);
    foreach ($st->fetchAll() as $r) {
        $events[] = [
            'kind' => 'event', 'id' => (int)$r['id'], 'title' => $cut($r['title'], 120),
            'date' => substr((string)$r['event_date'], 0, 10), 'time' => $hm($r['event_time']),
            'location' => $cut($r['location'] ?? '', 120), 'category' => $cut($r['category'] ?? '', 60),
        ];
    }
} catch (Throwable $e) { error_log('PYM site events: ' . $e->getMessage()); }

/* ---- Normal Serve: weekly slots for the next 21 days, minus cancelled dates ---- */
$normal = [];
try {
    $slots = $pdo->query("SELECT id, name, dow, slot_time FROM groups_slots ORDER BY dow ASC, slot_time ASC")->fetchAll();
    $skip = [];
    try {
        foreach ($pdo->query("SELECT slot_id, cancel_date FROM slot_cancellations")->fetchAll() as $r)
            $skip[(int)$r['slot_id'] . '|' . substr((string)$r['cancel_date'], 0, 10)] = true;
    } catch (Throwable $e) { /* table may not exist yet: nothing is cancelled */ }

    for ($i = 0; $i < 21; $i++) {
        $ts = strtotime("$today +$i day");
        $d = date('Y-m-d', $ts);
        $dow = (int)date('w', $ts);
        foreach ($slots as $s) {
            if ((int)$s['dow'] !== $dow || isset($skip[(int)$s['id'] . '|' . $d])) continue;
            $normal[] = [
                'kind' => 'normal', 'id' => (int)$s['id'], 'title' => $cut($s['name'], 120),
                'date' => $d, 'time' => $hm($s['slot_time']), 'location' => '', 'category' => 'Normal Serve',
            ];
        }
    }
} catch (Throwable $e) { error_log('PYM site normal serve: ' . $e->getMessage()); }

/* ---- Past (last 120 days), shown greyed-out on the calendar ---- */
$pastEvents = [];
try {
    $st = $pdo->prepare("SELECT e.id, e.title, e.event_date, e.event_time, e.location, c.name AS category
        FROM events e LEFT JOIN event_categories c ON c.id = e.category_id
        WHERE e.event_date < ? AND e.event_date >= DATE_SUB(?, INTERVAL 120 DAY)
        ORDER BY e.event_date ASC, e.event_time ASC, e.id ASC LIMIT 120");
    $st->execute([$today, $today]);
    foreach ($st->fetchAll() as $r) {
        $pastEvents[] = [
            'kind' => 'event', 'id' => (int)$r['id'], 'title' => $cut($r['title'], 120),
            'date' => substr((string)$r['event_date'], 0, 10), 'time' => $hm($r['event_time']),
            'location' => $cut($r['location'] ?? '', 120), 'category' => $cut($r['category'] ?? '', 60),
        ];
    }
} catch (Throwable $e) { error_log('PYM site past events: ' . $e->getMessage()); }

$pastNormal = [];
try {
    for ($i = 120; $i >= 1; $i--) {
        $ts = strtotime("$today -$i day"); $d = date('Y-m-d', $ts); $dow = (int)date('w', $ts);
        foreach (($slots ?? []) as $s) {
            if ((int)$s['dow'] !== $dow || isset(($skip ?? [])[(int)$s['id'] . '|' . $d])) continue;
            $pastNormal[] = ['kind' => 'normal', 'id' => (int)$s['id'], 'title' => $cut($s['name'], 120),
                'date' => $d, 'time' => $hm($s['slot_time']), 'location' => '', 'category' => 'Normal Serve'];
        }
    }
} catch (Throwable $e) { error_log('PYM site past normal: ' . $e->getMessage()); }

/* ---- General calendar: everything together, soonest first ---- */
$cal = array_merge($events, array_filter($normal, static function ($n) use ($today) {
    return $n['date'] <= date('Y-m-d', strtotime("$today +14 day"));
}));
usort($cal, static function ($a, $b) {
    return [$a['date'], $a['time'] ?? '99:99', $a['kind']] <=> [$b['date'], $b['time'] ?? '99:99', $b['kind']];
});

header('Cache-Control: public, max-age=30, s-maxage=60, stale-while-revalidate=300');
site_respond(true, '', [
    'today' => $today,
    'events' => $events,
    'normal' => array_slice($normal, 0, 30),
    'calendar' => array_slice($cal, 0, 40),
    'past_events' => $pastEvents,
    'past_normal' => $pastNormal,
]);
