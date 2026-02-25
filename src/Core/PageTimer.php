<?php
namespace WPSpeed\Core;

use WPSpeed\Contracts\TimerInterface;

class PageTimer implements TimerInterface
{
    private float $start;
    private float $end;

    public function __construct()
    {
        $this->start = microtime(true);

        add_action('shutdown', function() {
            $this->end = microtime(true);
        });
    }

    public function getExecutionTime(): float
    {
        return ($this->end ?? microtime(true)) - $this->start;
    }
}
