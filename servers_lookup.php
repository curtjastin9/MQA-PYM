<?php
/**
 * Finds, by itself, where the attendance system keeps its servers (members), which Mass each one
 * belongs to, and who the leaders are. It reads the table/column NAMES from information_schema
 * (never any data) and builds one safe SELECT. Result columns: id, first_name, last_name, role, is_leader, slot_id.
 *
 * If your tables are unusual, set the environment variable SITE_SERVERS_SQL to your own SELECT that
 * returns those six columns.
 */

/** $cols = ['table' => ['col' => true, ...], ...] (all lower-case). Returns [sql|null, explanation]. */
function pym_pick_servers_query(array $cols) {
    $skip = ['events','event_categories','groups_slots','slot_cancellations','rate_limits','attendance','attendances',
             'event_attendance','slot_attendance','login_attempts','sessions','audit_log','logs','settings'];
    $first = static function ($t, array $names) use ($cols) { foreach ($names as $n) if (isset($cols[$t][$n])) return $n; return null; };
    $q = static function ($s) { return '`' . str_replace('`', '', $s) . '`'; };

    $nameFirst = ['first_name','firstname','fname','given_name'];
    $nameLast  = ['last_name','lastname','lname','surname','family_name'];
    $nameFull  = ['full_name','fullname','member_name','server_name','name','nickname'];
    $slotCols  = ['slot_id','group_id','serving_slot_id','mass_id','schedule_id','slot'];
    $memCols   = ['member_id','server_id','person_id','user_id','youth_id'];
    $prefer    = ['members','servers','server_members','youth_members','youth','volunteers','persons','people','users'];

    // 1) candidate member tables
    $cand = [];
    foreach ($cols as $t => $_) {
        if (in_array($t, $skip, true) || preg_match('/(attend|log|session|cancel|categor|rate_)/', $t)) continue;
        $hasName = $first($t, $nameFirst) || $first($t, $nameFull);
        if (!$hasName) continue;
        $score = 0;
        $i = array_search($t, $prefer, true);
        if ($i !== false) $score += 100 - $i * 5;
        if ($first($t, $slotCols)) $score += 30;
        if ($first($t, ['is_leader','leader','is_head','is_group_leader','isleader'])) $score += 10;
        if ($first($t, $nameFirst) && $first($t, $nameLast)) $score += 5;
        $cand[$t] = $score;
    }
    if (!$cand) return [null, 'no table with name columns found'];
    arsort($cand); $M = array_key_first($cand);

    // 2) name columns
    $fc = $first($M, $nameFirst); $lc = $first($M, $nameLast);
    if ($fc) { $fe = "m.{$q($fc)}"; $le = $lc ? "m.{$q($lc)}" : "''"; }
    else { $full = $first($M, $nameFull); $fe = "m.{$q($full)}"; $le = "''"; }
    $idc = $first($M, ['id','member_id','server_id','user_id']) ?: null;
    if (!$idc) return [null, "table $M has no id column"];

    // 3) role + leader
    $rc = $first($M, ['role','position','duty','title','ministry_role']);
    $re = $rc ? "m.{$q($rc)}" : "NULL";
    $lcn = $first($M, ['is_leader','leader','is_head','is_group_leader','isleader']);
    if ($lcn)      $le2 = "(m.{$q($lcn)} IN (1,'1','yes','Yes','true','TRUE'))";
    elseif ($rc)   $le2 = "(LOWER(m.{$q($rc)}) LIKE '%leader%' OR LOWER(m.{$q($rc)}) LIKE '%head%')";
    else           $le2 = "0";

    // 4) which Mass: a column on the member table, or a link table
    $where = []; $join = ''; $slotExpr = null;
    $sc = $first($M, $slotCols);
    if ($sc) { $slotExpr = "m.{$q($sc)}"; $where[] = "$slotExpr IS NOT NULL"; }
    else {
        foreach ($cols as $L => $_) {
            if ($L === $M || in_array($L, $skip, true) || preg_match('/(attend|log|cancel|categor|rate_)/', $L)) continue;
            $ls = $first($L, $slotCols); $lm = $first($L, $memCols);
            if ($ls && $lm) { $join = " JOIN {$q($L)} l ON l.{$q($lm)} = m.{$q($idc)}"; $slotExpr = "l.{$q($ls)}"; break; }
        }
    }
    if (!$slotExpr) return [null, "no way found to link $M to a slot"];

    // 5) only active, not deleted
    $ac = $first($M, ['is_active','active','enabled']);
    if ($ac) $where[] = "(m.{$q($ac)} IS NULL OR m.{$q($ac)} IN (1,'1','yes','Yes','true','active','Active'))";
    if (isset($cols[$M]['deleted_at'])) $where[] = "m.`deleted_at` IS NULL";

    $sql = "SELECT m.{$q($idc)} AS id, $fe AS first_name, $le AS last_name, $re AS role, $le2 AS is_leader, $slotExpr AS slot_id"
         . " FROM {$q($M)} m$join" . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
         . " ORDER BY is_leader DESC, first_name ASC, last_name ASC LIMIT 1000";
    return [$sql, "table $M"];
}

/** Reads names of tables/columns of the current database and builds the query. */
function pym_servers_query(PDO $pdo) {
    $custom = getenv('SITE_SERVERS_SQL');
    if ($custom) return [$custom, 'SITE_SERVERS_SQL'];
    $cols = [];
    foreach ($pdo->query("SELECT TABLE_NAME AS t, COLUMN_NAME AS c FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE()")->fetchAll() as $r) {
        $cols[strtolower($r['t'])][strtolower($r['c'])] = true;
    }
    // keep original table-name case for quoting on case-sensitive servers
    $res = pym_pick_servers_query($cols);
    if ($res[0] !== null) {
        $orig = [];
        foreach ($pdo->query("SELECT DISTINCT TABLE_NAME AS t FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()")->fetchAll() as $r) $orig[strtolower($r['t'])] = $r['t'];
        foreach ($orig as $lo => $real) if ($lo !== $real) $res[0] = str_replace("`$lo`", "`$real`", $res[0]);
    }
    return $res;
}
