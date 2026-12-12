<?php
namespace App;
interface Notifier { public function send(string $message): string; }
