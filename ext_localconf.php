<?php

defined('TYPO3') or die();

// Configuration des plugins
\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'SendethicTypo3',
    'Unsubscribe',
    [
        \OrleansMetropole\SendethicTypo3\Controller\UnsubscribeController::class => 'unsubscribeSegment,confirmSegmentUnsubscribe,unsubscribeAll,confirmDeleteAll,success,error'
    ],
    [
        \OrleansMetropole\SendethicTypo3\Controller\UnsubscribeController::class => 'unsubscribeSegment,confirmSegmentUnsubscribe,unsubscribeAll,confirmDeleteAll,success,error'
    ],
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);

// Configuration des routes
$GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'] = array_merge(
    $GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'] ?? [],
    ['tx_sendethictypo3_unsubscribe[token]']
); 