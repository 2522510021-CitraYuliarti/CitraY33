<?php
spl_autoload_register(function ($class) {
    $rootDir = dirname(__DIR__);
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($rootDir, RecursiveDirectoryIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        if ($file->isFile() && strcasecmp($file->getFilename(), $class . '.php') === 0) {
            require_once $file->getPathname();
            return;
        }
    }

    echo "Class '$class' tidak ditemukan.<br>";
});
