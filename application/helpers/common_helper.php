<?php
//echo "Hello World !";
if (!function_exists('printArray')) {
  function printArray($data)
  {
    echo "<pre>";
    print_r($data);
    echo "</pre>";
  }
}
if (!function_exists('getFormattedDate')) {
  function getFormattedDate($date, $formate)
  {
    return date($formate, strtotime($date));
  }
}

if (!function_exists('lastMsgDate')) {
  function lastMsgDate($date)
  {
    $msgdate = date('Y-m-d', strtotime($date));
    $today = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));
    $daybefore = date('Y-m-d', strtotime('-2 day'));
    $lastweek = date('Y-m-d', strtotime('-6 day'));
    if ($msgdate == $today) {
      return date('h:i A', strtotime($date));
    } else if ($msgdate == $yesterday) {
      return 'Yesterday';
    } else if ($msgdate < $yesterday && $msgdate >= $lastweek) {
      return date('D', strtotime($date));
    } else {
      return date('d/m/Y', strtotime($date));
    }
  }
}
if (!function_exists('slugify')) {
  function slugify($text)
  {
    // Swap out Non "Letters" with a -
    $text = preg_replace('/[^\\pL\d]+/u', '-', $text);
    // Trim out extra -'s
    $text = trim($text, '-');
    // Convert letters that we have left to the closest ASCII representation
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    // Make text lowercase
    $text = strtolower($text);
    // Strip out anything we haven't been able to convert
    $text = preg_replace('/[^-\w]+/', '', $text);
    return $text;
  }
}
if (!function_exists('getToken')) {
  function getToken($length)
  {
    $token = "";
    $codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $codeAlphabet .= "abcdefghijklmnopqrstuvwxyz";
    $codeAlphabet .= "0123456789";
    $max = strlen($codeAlphabet); // edited
    for ($i = 0; $i < $length; $i++) {
      $token .= $codeAlphabet[crypto_rand_secure(0, $max - 1)];
    }
    return $token;
  }
}
if (!function_exists('crypto_rand_secure')) {
  function crypto_rand_secure($min, $max)
  {
    $range = $max - $min;
    if ($range < 1) return $min; // not so random...
    $log = ceil(log($range, 2));
    $bytes = (int) ($log / 8) + 1; // length in bytes
    $bits = (int) $log + 1; // length in bits
    $filter = (int) (1 << $bits) - 1; // set all lower bits to 1
    do {
      $rnd = hexdec(bin2hex(openssl_random_pseudo_bytes($bytes)));
      $rnd = $rnd & $filter; // discard irrelevant bits
    } while ($rnd > $range);
    return $min + $rnd;
  }
}
if (!function_exists('dateDifference')) {
  function dateDifference($date1, $date2)
  {
    $diff = abs(strtotime($date2) - strtotime($date1));

    $years   = floor($diff / (365 * 60 * 60 * 24));
    $months  = floor(($diff - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
    $days    = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24) / (60 * 60 * 24));

    $hours   = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24 - $days * 60 * 60 * 24) / (60 * 60));

    $minuts  = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24 - $days * 60 * 60 * 24 - $hours * 60 * 60) / 60);

    $seconds = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24 - $days * 60 * 60 * 24 - $hours * 60 * 60 - $minuts * 60));
    $cd = ' ';
    if ($years > 0) {
      $cd .= $years . ' years ';
    }
    if ($months > 0) {
      $cd .= $months . ' months ';
    }
    if ($days > 0) {
      $cd .= $days . ' days ';
    }
    if ($hours > 0) {
      $cd .= $hours . ' hours ';
    }
    if ($minuts > 0) {
      $cd .= $minuts . ' minuts ';
    }
    if ($seconds > 0) {
      $cd .= $seconds . ' seconds ';
    }
    return $cd;
  }
}
if (!function_exists('encrption')) {
  function encrption($data)
  {
    return openssl_encrypt($data, CIPHERING_VALUE, ENCRYPTION_KEY);
  }
}
if (!function_exists('decrption')) {
  function decrption($data)
  {
    return openssl_decrypt($data, CIPHERING_VALUE, ENCRYPTION_KEY);
  }
}
