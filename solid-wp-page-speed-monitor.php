<?php
/**
 * Plugin Name: SOLID WP Page Speed Monitor
 * Description: Measures WordPress PHP page generation time using SOLID principles and PSR-11 container.
 * Version: 1.0.0
 * Author: Leva Lukyanov
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/src/Infrastructure/Container.php';

spl_autoload_register(function ($class) {
    $prefix = 'WPSpeed\\';
    $base_dir = __DIR__ . '/src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use WPSpeed\Infrastructure\Container;
use WPSpeed\Contracts\TimerInterface;
use WPSpeed\Contracts\PageSpeedStorageInterface;
use WPSpeed\Core\PageTimer;
use WPSpeed\Storage\DatabasePageSpeedRepository;
use WPSpeed\Presentation\Shortcode;
use WPSpeed\Infrastructure\Database\SchemaManager;

$container = new Container();

$container->singleton(TimerInterface::class, PageTimer::class);
$container->singleton(PageSpeedStorageInterface::class, DatabasePageSpeedRepository::class);
$container->bind(Shortcode::class);

add_action('plugins_loaded', function() use ($container) {
    $container->get(Shortcode::class);
});

register_activation_hook(__FILE__, function () {

    $schemaManager = new SchemaManager();
    $schemaManager->createTables();
});
