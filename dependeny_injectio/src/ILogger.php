<?php

namespace Ivan4444444\DependenyInjenctio;

use
interface ILogger
{
public function log(string $message): void{
    echo $message . PHP_EOL;
}
}