<?php
namespace WPSpeed\Storage;

use WPSpeed\Contracts\PageSpeedStorageInterface;

class DatabasePageSpeedRepository implements PageSpeedStorageInterface
{
    public function save(float $time): void
    {
        global $wpdb;

        $wpdb->insert(
            $wpdb->prefix . 'page_speed',
            [
                'load_time' => $time,
                'created_at' => current_time('mysql')
            ]
        );
    }
}
