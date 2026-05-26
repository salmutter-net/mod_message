<?php defined('_JEXEC') or die;

/** @var string $modId */
/** @var string $eyebrow */
/** @var string $headlinePrimary */
/** @var string $headlineSecondary */
/** @var string $body */
/** @var string $ctaUrl */
/** @var string $ctaText */
/** @var string $ctaTarget */

$c = 'mod-message';
?>
<div id="<?= $modId ?>" class="<?= $c ?>">

    <?php if ($eyebrow) : ?>
        <p class="<?= $c ?>__eyebrow"><?= htmlspecialchars($eyebrow, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <h2 class="<?= $c ?>__headline">
        <strong class="<?= $c ?>__headline-primary"><?= htmlspecialchars($headlinePrimary, ENT_QUOTES, 'UTF-8') ?></strong>
        <?php if ($headlineSecondary) : ?>
            <span class="<?= $c ?>__headline-secondary"><?= htmlspecialchars($headlineSecondary, ENT_QUOTES, 'UTF-8') ?></span>
        <?php endif; ?>
    </h2>

    <?php if ($body) : ?>
        <div class="<?= $c ?>__body">
            <?= $body ?>
        </div>
    <?php endif; ?>

    <?php if ($ctaUrl) : ?>
        <div class="<?= $c ?>__cta">
            <a href="<?= htmlspecialchars($ctaUrl, ENT_QUOTES, 'UTF-8') ?>"
               class="<?= $c ?>__button"
               <?php if ($ctaTarget === '_blank') : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>>
                <?= htmlspecialchars($ctaText, ENT_QUOTES, 'UTF-8') ?>
            </a>
        </div>
    <?php endif; ?>

</div>
