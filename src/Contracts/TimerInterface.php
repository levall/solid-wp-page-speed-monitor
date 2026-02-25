<?php
namespace WPSpeed\Contracts;

interface TimerInterface
{
    public function getExecutionTime(): float;
}
