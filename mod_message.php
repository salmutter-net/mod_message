<?php defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Router\Route;

/** @var \Joomla\CMS\WebAsset\WebAssetManager $wa */
$wa       = $app->getDocument()->getWebAssetManager();
$template = $app->getTemplate();

$moduleName = 'mod_message';

// Base CSS (always loaded from module)
$wa->registerAndUseStyle("{$moduleName}.base", "media/{$moduleName}/css/default.css", [], ['media' => 'all']);

// Localized CSS from template
// Compiled to: media/templates/site/{template}/css/{module}/local.css
$localCss = "media/templates/site/{$template}/css/{$moduleName}/local.css";
if (file_exists(JPATH_ROOT . "/{$localCss}")) {
    $wa->registerAndUseStyle("{$moduleName}.local", $localCss, [], ['media' => 'all']);
}

// Localized JS from template
// Compiled to: media/templates/site/{template}/js/{module}/local.js
$localJs = "media/templates/site/{$template}/js/{$moduleName}/local.js";
if (file_exists(JPATH_ROOT . "/{$localJs}")) {
    $wa->registerAndUseScript("{$moduleName}.local", $localJs, ['version' => 'auto'], ['type' => 'module']);
}

$modId            = 'mod-message-' . $module->id;
$eyebrow          = $params->get('eyebrow', '');
$headlinePrimary  = $params->get('headline_primary', '');
$headlineSecondary = $params->get('headline_secondary', '');
$body             = $params->get('body', '');

// Bail if no primary headline
if (empty($headlinePrimary)) {
    return;
}

// CTA link resolution
$ctaLinktype = $params->get('cta_linktype', 'none');
$ctaUrl      = '';
$ctaText     = $params->get('cta_text', 'Mehr erfahren');
$ctaTarget   = $params->get('cta_target', '_self');

if ($ctaLinktype !== 'none') {
    switch ($ctaLinktype) {
        case 'url':
            $ctaUrl = $params->get('cta_url', '');
            break;
        case 'article':
            $articleId = (int) $params->get('cta_article', 0);
            if ($articleId > 0) {
                $ctaUrl = Route::_('index.php?option=com_content&view=article&id=' . $articleId);
            }
            break;
        case 'menu':
            $menuId = (int) $params->get('cta_menu', 0);
            if ($menuId > 0) {
                $ctaUrl = 'index.php?Itemid=' . $menuId;
            }
            break;
    }
}

require ModuleHelper::getLayoutPath('mod_message', $params->get('layout', 'default'));
