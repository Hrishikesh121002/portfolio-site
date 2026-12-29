<?php
declare(strict_types=1);
$envPath=dirname(__DIR__).'/.env';
if (is_readable($envPath)) foreach (file($envPath,FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $line) {
 $line=trim($line); if ($line===''||str_starts_with($line,'#')||!str_contains($line,'=')) continue;
 [$key,$value]=explode('=',$line,2); $key=trim($key); $value=trim(trim($value), "\"'");
 if ($key!==''&&getenv($key)===false) { putenv($key.'='.$value); $_ENV[$key]=$value; }
}
