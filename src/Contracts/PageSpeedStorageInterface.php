<?php
namespace WPSpeed\Contracts;

interface PageSpeedStorageInterface
{
    public function save(float $time): void;
}
