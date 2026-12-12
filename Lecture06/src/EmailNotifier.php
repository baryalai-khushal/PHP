<?php
namespace App;
class EmailNotifier implements Notifier { public function send(string $message): string { return 'Email notification prepared: '.$message; } }
