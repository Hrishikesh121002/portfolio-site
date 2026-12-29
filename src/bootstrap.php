<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/config/env.php';
require_once __DIR__.'/security.php';
$secure=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')||getenv('COOKIE_SECURE')==='true';
session_name('portfolio_session'); session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$secure,'httponly'=>true,'samesite'=>'Lax']);
if(session_status()!==PHP_SESSION_ACTIVE) session_start();
try {
 $dsn=sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',getenv('DB_HOST')?:'127.0.0.1',getenv('DB_PORT')?:'3306',getenv('DB_NAME')?:'portfolio');
 $pdo=new PDO($dsn,getenv('DB_USER')?:'portfolio',getenv('DB_PASSWORD')?:'', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
} catch(PDOException $exception) { error_log('Database connection failed: '.$exception->getMessage()); http_response_code(503); exit('The portfolio is temporarily unavailable.'); }
