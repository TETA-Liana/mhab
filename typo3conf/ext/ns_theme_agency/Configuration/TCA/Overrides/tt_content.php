\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPlugin(
    array(
        'File List',
        'ns_file_list',
        'content-special-menu'
    ),
    'CType',
    'ns_theme_agency'
);

$GLOBALS['TCA']['tt_content']['types']['ns_file_list'] = array(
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
            --palette--;;access,
    '
); 