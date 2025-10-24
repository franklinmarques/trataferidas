<?php

/**
 * Get the file extension
 *
 * @param $fname
 * @return false|string|string[]
 */
function get_ext($fname): array|false|string
{
    $up_filename = $_FILES[$fname]['name'] ?? null;
    if (is_null($up_filename)) {
        return false;
    }
    $file_ext = strstr($up_filename, '.');
    if ($file_ext === false) {
        return false;
    }
    return str_replace('.', '', $file_ext);
}


/**
 * Check if file extension matches
 *
 * @param $allowed_ext
 * @param $my_ext
 * @return bool
 */
function ext_check($allowed_ext, $my_ext): bool
{
    $arr1 = explode('|', $allowed_ext);
    $count_arr1 = count(explode('|', $allowed_ext));

    for ($i = 0; $i < $count_arr1; $i++) {
        $arr1[$i] = '.' . $arr1[$i];
    }

    $stat = false;
    for ($i = 0; $i < $count_arr1; $i++) {
        if ($my_ext == $arr1[$i]) {
            $stat = true;
            break;
        }
    }

    return $stat;
}


/**
 * Get auto increment value from table
 *
 * @param $pdo
 * @param $tbl_name
 * @return mixed|null
 */
function get_ai_id($pdo, $tbl_name): mixed
{
    $statement = $pdo->prepare("SHOW TABLE STATUS LIKE '$tbl_name'");
    $statement->execute();
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return $result['Auto_increment'] ?? null;
}


/**
 * Convert RGBA to RGB without alpha
 *
 * @param $hex
 * @param $alpha
 * @return string
 */
function rgba2rgb($hex, $alpha): string
{
    if (!str_contains($hex, '#')) {
        $hex = '#' . $hex;
    }
    if (strlen($hex) > 4) {
        list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
    } else {
        list($r, $g, $b) = sscanf($hex, "#%01x%01x%01x");
    }
    $cor1 = round((1 - $alpha) * 255 + $alpha * $r);
    $cor2 = round((1 - $alpha) * 255 + $alpha * $g);
    $cor3 = round((1 - $alpha) * 255 + $alpha * $b);

    return '#' . dechex($cor1) . dechex($cor2) . dechex($cor3);
}

function removeAccents($str): false|string
{
    return iconv('UTF-8', 'ASCII', $str);
}

function is_mobile(): bool
{
    if (empty($_SERVER['HTTP_USER_AGENT'])) {
        return false; // No user agent, assume not mobile
    }
    $user_agent = strtolower($_SERVER['HTTP_USER_AGENT']);
    // Check for common mobile device keywords
    if (str_contains($user_agent, 'mobile') ||
        str_contains($user_agent, 'android') ||
        str_contains($user_agent, 'silk/') ||
        str_contains($user_agent, 'kindle') ||
        str_contains($user_agent, 'blackberry') ||
        str_contains($user_agent, 'opera mini') ||
        str_contains($user_agent, 'opera mobi') ||
        str_contains($user_agent, 'iphone') || // Specific iOS devices
        str_contains($user_agent, 'ipad')) {
        return true;
    }
    return false;
}
