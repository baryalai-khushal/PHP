<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_save_path(__DIR__ . '/../storage');
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
}
date_default_timezone_set('Asia/Kabul');
function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function input(string $key, ?array $source = null): string {
    $value = ($source ?? $_POST)[$key] ?? '';
    return is_scalar($value) ? trim((string) $value) : '';
}
function isPost(): bool { return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'; }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrfField(): void { echo '<input type="hidden" name="csrf" value="'.e(csrf()).'">'; }
function verifyCsrf(): void {
    if (!hash_equals(csrf(), input('csrf'))) { http_response_code(403); exit('Invalid form token. Reload the form and try again.'); }
}
function redirect(string $url): never { header('Location: '.$url, true, 303); exit; }
function field(string $name, string $label, string $type = 'text', string $value = '', bool $required = true): void {
    echo '<label>'.e($label).'<input type="'.e($type).'" name="'.e($name).'" value="'.e($value).'" '.($required?'required':'').' maxlength="255"'.($type==='number'?' step="any"':'').'></label>';
}
function selectField(string $name, string $label, array $options, string $value = ''): void {
    echo '<label>'.e($label).'<select name="'.e($name).'">';
    foreach ($options as $key => $text) echo '<option value="'.e($key).'" '.((string)$key===$value?'selected':'').'>'.e($text).'</option>';
    echo '</select></label>';
}
function errors(array $errors): void { if ($errors) { echo '<ul class="errors" role="alert">'; foreach ($errors as $key=>$error) echo '<li>'.e(is_string($key)?$key.': ':'').e($error).'</li>'; echo '</ul>'; } }
function table(array $headers, array $rows): void {
    echo '<div class="table-wrap"><table><thead><tr>'; foreach ($headers as $h) echo '<th>'.e($h).'</th>'; echo '</tr></thead><tbody>';
    foreach ($rows as $row) { echo '<tr>'; foreach ($row as $cell) echo '<td>'.e($cell).'</td>'; echo '</tr>'; }
    echo '</tbody></table></div>';
}
function pageHeader(string $title): void {
    $script = str_replace('\\','/',$_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $base = preg_replace('~/Lecture\d{2}/.*$~', '', $script);
    if ($base === $script) $base = dirname($script);
    $base = rtrim($base, '/.');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).'</title><link rel="stylesheet" href="'.e($base).'/shared/style.css"><script defer src="'.e($base).'/shared/app.js"></script></head><body><main><nav><a href="'.e($base).'/index.php">PHP Homework</a> / <a href="../index.php">Lecture</a></nav><h1>'.e($title).'</h1>';
}
function pageFooter(): void { echo '</main></body></html>'; }
function readRecords(string $file): array {
    if (!is_file($file)) return [];
    $rows=[]; foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) { $row=json_decode($line,true); if (is_array($row)) $rows[]=$row; } return $rows;
}
function appendRecord(string $file, array $record): void {
    if (!is_dir(dirname($file)) && !mkdir(dirname($file),0755,true)) throw new RuntimeException('Cannot create data directory.');
    if (file_put_contents($file,json_encode($record,JSON_THROW_ON_ERROR).PHP_EOL,FILE_APPEND|LOCK_EX)===false) throw new RuntimeException('Cannot save record.');
}
