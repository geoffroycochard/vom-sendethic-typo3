<?php

defined('TYPO3') or die();

// Configuration du plugin Unsubscribe
\TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
    'SendethicTypo3',
    'Unsubscribe',
    'Newsletter - Désabonnement',
    flexForm: 'FILE:EXT:sendethic_typo3/Configuration/FlexForms/NewsletterUnsubscribe.xml'
);

// Configuration des champs du plugin
$GLOBALS['TCA']['tt_content']['types']['list']['subtypes_excludelist']['sendethictypo3_unsubscribe'] = 'layout,select_key,pages,recursive';