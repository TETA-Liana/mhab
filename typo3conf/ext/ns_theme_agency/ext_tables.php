<?php
defined('TYPO3_MODE') || die();

// Your extension key
$_EXTKEY = 'ns_theme_agency';

// Add default include static TypoScript (for root page)
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
    $_EXTKEY,
    'Configuration/TypoScript',
    '[NITSAN] T3 Agency | Free Business TYPO3 Template'
);

// Add new plugin to the list
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPlugin(
    [
        'File List',        // Plugin title
        'ns_file_list',     // Plugin key
        'content-special-menu' // Icon (optional)
    ],
    'CType',
    $_EXTKEY
);

// Register TCA for the plugin (corrected showitem)
$GLOBALS['TCA']['tt_content']['types']['ns_file_list'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            --palette--;;headers,
            file_collection;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:file_collections.description,
        --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance,
            --palette--;;frames,
            --palette--;;appearanceLinks,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
            --palette--;;language,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access
    '
];
