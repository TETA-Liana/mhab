<?php


error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);


call_user_func(static function () {
    $classLoader = require __DIR__ . '/vendor/autoload.php';
    \TYPO3\CMS\Core\Core\SystemEnvironmentBuilder::run(
        0,
        \TYPO3\CMS\Core\Core\SystemEnvironmentBuilder::REQUESTTYPE_FE
    );
    \TYPO3\CMS\Core\Core\Bootstrap::init($classLoader)
        ->get(\TYPO3\CMS\Frontend\Http\Application::class)
        ->run();
});
