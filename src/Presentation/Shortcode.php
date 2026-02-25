<?php
namespace WPSpeed\Presentation;

use WPSpeed\Contracts\TimerInterface;
use WPSpeed\Contracts\PageSpeedStorageInterface;

class Shortcode
{
    private TimerInterface $timer;
    private PageSpeedStorageInterface $storage;

    public function __construct(
        TimerInterface $timer,
        PageSpeedStorageInterface $storage
    ) {
        $this->timer = $timer;
        $this->storage = $storage;

        add_shortcode('page_speed', [$this, 'render']);
    }

    public function render(): string
    {
        $time = $this->timer->getExecutionTime();
        $this->storage->save($time);

        return sprintf(
            '<div class="wp-page-speed">Page generated in %.4f seconds</div>',
            $time
        );
    }
}
