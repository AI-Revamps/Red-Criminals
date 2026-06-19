<?php
/**
 * mysql_* compatibiliteitslaag voor baseline-screenshots (T-004).
 * Alleen actief in de Docker dev-omgeving via auto_prepend_file.
 * Wraps mysqli_* zodat de originele code op PHP 8.3 draait zonder aanpassingen.
 * Wordt NIET geladen in productie; verdwijnt na T-020 (PDO-migratie).
 */

$GLOBALS['_mc_link'] = null;

function mysql_pconnect($host, $user, $pass) {
    $host = getenv('DB_HOST') ?: $host;
    $user = getenv('DB_USER') ?: $user;
    $pass = getenv('DB_PASS') ?: $pass;
    $link = @mysqli_connect("p:{$host}", $user, $pass);
    if ($link) {
        $GLOBALS['_mc_link'] = $link;
    }
    return $link ?: false;
}

function mysql_connect($host, $user, $pass) {
    return mysql_pconnect($host, $user, $pass);
}

function mysql_select_db($db, $link = null) {
    $link = $link ?: $GLOBALS['_mc_link'];
    $db   = getenv('DB_NAME') ?: $db;
    return mysqli_select_db($link, $db);
}

function mysql_query($query, $link = null) {
    $link = $link ?: $GLOBALS['_mc_link'];
    $res  = mysqli_query($link, $query);
    if ($res === false) {
        // Sla query-fouten stil op zoals het originele @ deed
        return false;
    }
    return $res;
}

function mysql_fetch_object($result) {
    if (!$result || $result === true) return false;
    return mysqli_fetch_object($result);
}

function mysql_fetch_array($result, $type = MYSQLI_BOTH) {
    if (!$result || $result === true) return false;
    return mysqli_fetch_array($result, $type);
}

function mysql_num_rows($result) {
    if (!$result || $result === true) return 0;
    return mysqli_num_rows($result);
}

function mysql_insert_id($link = null) {
    $link = $link ?: $GLOBALS['_mc_link'];
    return mysqli_insert_id($link);
}

function mysql_result($result, $row, $field = 0) {
    if (!$result || $result === true) return null;
    mysqli_data_seek($result, $row);
    $row_data = mysqli_fetch_array($result, MYSQLI_BOTH);
    return $row_data[$field] ?? null;
}

function mysql_error($link = null) {
    $link = $link ?: $GLOBALS['_mc_link'];
    return $link ? mysqli_error($link) : 'No connection';
}

function mysql_affected_rows($link = null) {
    $link = $link ?: $GLOBALS['_mc_link'];
    return mysqli_affected_rows($link);
}

function mysql_real_escape_string($str, $link = null) {
    $link = $link ?: $GLOBALS['_mc_link'];
    return $link ? mysqli_real_escape_string($link, $str) : addslashes($str);
}

function mysql_escape_string($str) {
    return mysql_real_escape_string($str);
}
