<?php
declare(strict_types=1);
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string { if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
function verify_csrf(?string $candidate): bool { return is_string($candidate) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $candidate); }
function client_ip(): string { return (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'); }
function rate_limit_allows(PDO $pdo, string $ip): bool {
    $window=900; $now=time(); $key=hash_hmac('sha256',$ip,getenv('APP_KEY')?:'replace-this-app-key');
    $stmt=$pdo->prepare('SELECT attempts,window_started FROM rate_limits WHERE ip_hash=?'); $stmt->execute([$key]); $row=$stmt->fetch();
    if (!$row || $now-(int)$row['window_started'] >= $window) { $s=$pdo->prepare('INSERT INTO rate_limits(ip_hash,attempts,window_started) VALUES(?,1,?) ON DUPLICATE KEY UPDATE attempts=1,window_started=VALUES(window_started)'); $s->execute([$key,$now]); return true; }
    if ((int)$row['attempts'] >= 5) return false;
    $s=$pdo->prepare('UPDATE rate_limits SET attempts=attempts+1 WHERE ip_hash=?'); $s->execute([$key]); return true;
}
