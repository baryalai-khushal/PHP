<?php
namespace App;
class SmsNotifier implements Notifier { public function send(string $message): string { return 'Sms notification prepared: '.$message; } }
