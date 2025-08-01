<?php
return array (
  'rca_website' => 
  array (
    'base' => '/rca_website',
    'errorHandling' => 
    array (
      0 => 
      array (
        'errorCode' => 404,
        'errorHandler' => 'Page',
        'errorContentSource' => 't3://page?uid=4',
      ),
    ),
    'languages' => 
    array (
      0 => 
      array (
        'title' => 'English',
        'enabled' => true,
        'languageId' => 0,
        'base' => '/',
        'typo3Language' => 'default',
        'locale' => 'en_US.UTF-8',
        'iso-639-1' => 'en',
        'navigationTitle' => 'English',
        'hreflang' => 'en-US',
        'direction' => '',
        'flag' => 'gb',
      ),
    ),
    'rootPageId' => 1,
    'routeEnhancers' => 
    array (
      'NewsPlugin' => 
      array (
        'type' => 'Extbase',
        'limitToPages' => 
        array (
          0 => 13,
          1 => 0,
          2 => 0,
        ),
        'extension' => 'News',
        'plugin' => 'Pi1',
        'routes' => 
        array (
          0 => 
          array (
            'routePath' => '/{news_title}',
            '_controller' => 'News::detail',
            '_arguments' => 
            array (
              'news_title' => 'news',
            ),
          ),
          1 => 
          array (
            'routePath' => '/{category_name}',
            '_controller' => 'News::list',
            '_arguments' => 
            array (
              'category_name' => 'overwriteDemand/categories',
            ),
          ),
          2 => 
          array (
            'routePath' => '/{tag_name}',
            '_controller' => 'News::list',
            '_arguments' => 
            array (
              'tag_name' => 'overwriteDemand/tags',
            ),
          ),
        ),
        'defaultController' => 'News::list',
        'aspects' => 
        array (
          'news_title' => 
          array (
            'type' => 'PersistedAliasMapper',
            'tableName' => 'tx_news_domain_model_news',
            'routeFieldName' => 'path_segment',
          ),
          'category_name' => 
          array (
            'type' => 'PersistedAliasMapper',
            'tableName' => 'sys_category',
            'routeFieldName' => 'title',
          ),
          'tag_name' => 
          array (
            'type' => 'PersistedAliasMapper',
            'tableName' => 'tx_news_domain_model_tag',
            'routeFieldName' => 'title',
          ),
        ),
      ),
    ),
    'routes' => 
    array (
      0 => 
      array (
        'route' => 'robots.txt',
        'type' => 'staticText',
        'content' => 'User-agent: *
Disallow: /typo3/
Disallow: /typo3_src/
Allow: /typo3/sysext/frontend/Resources/Public/*
',
      ),
      1 => 
      array (
        'route' => 'sitemap.xml',
        'type' => 'uri',
        'source' => 'http://t3t-agency.ddev.site/?sitemap=pages&type=1533906435',
      ),
    ),
    'websiteTitle' => '',
  ),
);
#