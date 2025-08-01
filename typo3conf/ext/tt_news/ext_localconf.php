<?php
defined('TYPO3_MODE') or die();

call_user_func(function () {
    /**
     * Register Datahandler hooks:
     */
    // Hook to prevent saving news/categories with unauthorized categories
    $GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_tcemain.php']['processDatamapClass']['tt_news'] =
        \RG\TtNews\Hooks\DataHandlerHook::class;

    // Hook to prevent saving news record with non-allowed categories during command execution
    $GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_tcemain.php']['processCmdmapClass']['tt_news'] =
        \RG\TtNews\Hooks\DataHandlerHook::class;

    // Add TypoScript setup for the plugin
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(
        '
        plugin.tt_news = USER
        plugin.tt_news {
            userFunc = ' . \RG\TtNews\Plugin\TtNews::class . '->main_news
            enableConfigValidation = 1
        }
        '
    );

    // Add default rendering for pi_layout plugin
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScript(
        'tt_news',
        'setup',
        'tt_content.list.20.9 =< plugin.tt_news',
        'defaultContentRendering'
    );

    if (TYPO3_MODE === 'BE') {
        // Apply PageTSconfig from external file
        \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig(
            '<INCLUDE_TYPOSCRIPT: source="FILE:EXT:tt_news/Configuration/PageTS/PageTs.ts">'
        );

        // Register Page module hook for extension summary
        $GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['cms/layout/class.tx_cms_layout.php']['list_type_Info']['9']['tt_news'] =
            \RG\TtNews\Hooks\PageModuleHook::class . '->getExtensionSummary';
    }

    // Setup caching configuration if not already present
    if (!isset($GLOBALS['TYPO3_CONF_VARS']['SYS']['caching']['cacheConfigurations']['tt_news_cache'])) {
        $GLOBALS['TYPO3_CONF_VARS']['SYS']['caching']['cacheConfigurations']['tt_news_cache'] = [
            'backend' => \TYPO3\CMS\Core\Cache\Backend\Typo3DatabaseBackend::class,
            'frontend' => \TYPO3\CMS\Core\Cache\Frontend\VariableFrontend::class,
        ];
    }

    
    $GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_tcemain.php']['clearAllCache_additionalTables']['tt_news_cache'] = 'tt_news_cache';

   
    $configuredCookieName = trim($GLOBALS['TYPO3_CONF_VARS']['BE']['cookieName']) ?: 'be_typo_user';
    if (!empty($_COOKIE[$configuredCookieName])) {
        $GLOBALS['TYPO3_CONF_VARS']['FE']['pageNotFoundOnCHashError'] = 0;
    }

 
    $GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['formDataGroup']['tcaDatabaseRecord'][\RG\TtNews\Form\FormDataProvider::class] = [
        'depends' => [
            \TYPO3\CMS\Backend\Form\FormDataProvider\DatabaseRowInitializeNew::class,
        ],
    ];
    
    $GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['ext/install']['update']['migrateImagesToFal'] = \RG\TtNews\Update\MigrateImagesToFal::class;
    $GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['ext/install']['update']['migrateCatImagesToFal'] = \RG\TtNews\Update\MigrateCatImagesToFal::class;
    $GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['ext/install']['update']['migrateFileAttachmentsToFal'] = \RG\TtNews\Update\MigrateFileAttachmentsToFal::class;
    $GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['ext/install']['update']['tt_news_populateslugs'] = \RG\TtNews\Update\PopulateNewsSlugs::class;

    
    $GLOBALS['TYPO3_CONF_VARS']['SYS']['routing']['aspects']['ArchiveValueMapper'] = \RG\TtNews\Routing\Aspect\ArchiveValueMapper::class;
});
