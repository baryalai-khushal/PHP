<?php
namespace App;
trait Logger {
    public function log(string $message): void { \appendRecord(__DIR__.'/../../storage/oop.log',['time'=>date(DATE_ATOM),'class'=>static::class,'message'=>$message]); }
}
