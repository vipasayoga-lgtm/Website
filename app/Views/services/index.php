<?php

use App\Core\View;

$pageTitle = 'Book a Session — Vipasa Yoga';
$pageCss = 'services';
$portal = 'client';
$active = 'services';
$selectedProgram = trim((string) ($selectedProgram ?? ''));
$instructorsBase = $instructorsBase ?? '/instructors';
$programs = $programs ?? [];
?>
<div class="services-page container page-enter">
    <div class="services-hero">
        <h1 class="services-hero__title">Book a Yoga Session</h1>
        <p class="services-hero__subtitle">Choose your yoga program, select a package, and pick the instructor right for you.</p>
    </div>

    <?php if ($selectedProgram !== ''): ?>
    <div class="card mb-6 flex items-center justify-between flex-wrap gap-3" id="selected-program-banner" style="padding:14px 20px;border-left:4px solid var(--color-accent);background:var(--surface-card)">
        <div class="flex items-center gap-3">
            <span class="badge badge-confirmed" style="font-size:0.75rem">Selected Program</span>
            <strong id="selected-program-name" style="font-size:1rem"><?= View::e($selectedProgram) ?></strong>
            <span class="text-muted" style="font-size:0.875rem">Now choose a session package below to select your instructor.</span>
        </div>
        <a href="#choose-package" class="btn btn-accent btn-sm">Choose Package ↓</a>
    </div>
    <?php else: ?>
    <div class="card mb-6 flex items-center justify-between flex-wrap gap-3" id="selected-program-banner" hidden style="padding:14px 20px;border-left:4px solid var(--color-accent);background:var(--surface-card)">
        <div class="flex items-center gap-3">
            <span class="badge badge-confirmed" style="font-size:0.75rem">Selected Program</span>
            <strong id="selected-program-name" style="font-size:1rem"></strong>
            <span class="text-muted" style="font-size:0.875rem">Now choose a session package below to select your instructor.</span>
        </div>
        <a href="#choose-package" class="btn btn-accent btn-sm">Choose Package ↓</a>
    </div>
    <?php endif; ?>

    <?php if (!empty($programs)): ?>
    <div class="mb-10" id="choose-program">
        <div class="flex items-center justify-between flex-wrap gap-2 mb-4">
            <div>
                <h2 style="font-size:1.25rem;font-weight:var(--font-weight-semibold);margin:0">1. Choose Your Yoga Program</h2>
                <p class="text-muted" style="margin:2px 0 0;font-size:0.875rem">All practice styles available for booking.</p>
            </div>
            <span class="chip"><?= count($programs) ?> programs</span>
        </div>
        <div class="service-grid">
            <?php foreach ($programs as $i => $program):
                $isSelected = $selectedProgram !== '' && strcasecmp($selectedProgram, (string) $program['name']) === 0;
            ?>
            <div class="package-card program-select-card<?= $isSelected ? ' is-featured' : '' ?>"
                 data-program-name="<?= View::e($program['name']) ?>"
                 data-reveal data-reveal-delay="<?= ($i % 3) + 1 ?>">
                <?php if ($isSelected): ?>
                <span class="package-card__ribbon">Selected</span>
                <?php endif; ?>
                <?php if (!empty($program['img'])): ?>
                <div class="package-card__media">
                    <img src="<?= View::e($program['img']) ?>" alt="<?= View::e($program['name']) ?>" style="object-position:<?= View::e($program['imgPos'] ?? 'center 25%') ?>" loading="lazy">
                </div>
                <?php endif; ?>
                <div class="package-card__name">Yoga Program</div>
                <h3><?= View::e($program['name']) ?></h3>
                <p class="text-muted" style="margin-bottom:var(--space-5)"><?= View::e($program['description'] ?? '') ?></p>
                <button type="button" class="btn <?= $isSelected ? 'btn-primary' : 'btn-accent' ?> btn-block select-program-btn">
                    <?= $isSelected ? 'Selected ✓ — Pick Package ↓' : 'Book Now' ?>
                </button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div id="choose-package">
        <div class="flex items-center justify-between flex-wrap gap-2 mb-4">
            <div>
                <h2 style="font-size:1.25rem;font-weight:var(--font-weight-semibold);margin:0">2. Choose a Session Package</h2>
                <p class="text-muted" style="margin:2px 0 0;font-size:0.875rem">Pick a package, then choose your instructor.</p>
            </div>
            <span class="chip"><?= count($packages) ?> packages</span>
        </div>

        <?php if (empty($packages)): ?>
        <p class="text-muted text-center">No packages are available right now. Please check back soon.</p>
        <?php else: ?>
        <div class="service-grid">
            <?php foreach ($packages as $i => $package):
                $href = $instructorsBase . '?package=' . (int) $package['id'] . ($selectedProgram !== '' ? '&program=' . urlencode($selectedProgram) : '');
            ?>
            <div class="package-card<?= !empty($package['is_featured']) && $i === 1 ? ' is-featured' : '' ?>" data-reveal data-reveal-delay="<?= ($i % 3) + 1 ?>">
                <?php if (!empty($package['is_featured']) && $i === 1): ?>
                <span class="package-card__ribbon">Most popular</span>
                <?php endif; ?>
                <div class="package-card__name"><?= (int) $package['sessions_count'] ?> session<?= (int) $package['sessions_count'] > 1 ? 's' : '' ?></div>
                <h3><?= View::e($package['name']) ?></h3>
                <div class="package-card__price">
                    <span class="package-card__price-value"><?= View::e($package['currency']) ?> <?= number_format((float) $package['price'], 2) ?></span>
                </div>
                <p class="text-muted"><?= View::e($package['description']) ?></p>
                <div class="package-card__features">
                    <div class="package-card__feature"><?= View::icon('check') ?> <?= (int) $package['duration_minutes'] ?> minutes per session</div>
                    <div class="package-card__feature"><?= View::icon('check') ?> Up to <?= (int) $package['max_participants'] ?> participant<?= (int) $package['max_participants'] > 1 ? 's' : '' ?></div>
                </div>
                <a href="<?= View::e($href) ?>" class="btn btn-accent btn-block package-choose-btn" data-package-id="<?= (int) $package['id'] ?>">Choose instructor</a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script type="module">
const instructorsBase = <?= json_encode($instructorsBase) ?>;
const banner = document.getElementById('selected-program-banner');
const bannerName = document.getElementById('selected-program-name');
const programCards = document.querySelectorAll('.program-select-card');
const packageLinks = document.querySelectorAll('.package-choose-btn');
const packagesSection = document.getElementById('choose-package');

function selectProgram(programName, shouldScroll = true) {
    programCards.forEach((card) => {
        const isMatch = card.dataset.programName === programName;
        card.classList.toggle('is-featured', isMatch);

        let ribbon = card.querySelector('.package-card__ribbon');
        if (isMatch && !ribbon) {
            ribbon = document.createElement('span');
            ribbon.className = 'package-card__ribbon';
            ribbon.textContent = 'Selected';
            card.prepend(ribbon);
        } else if (!isMatch && ribbon) {
            ribbon.remove();
        }

        const btn = card.querySelector('.select-program-btn');
        if (btn) {
            btn.classList.toggle('btn-primary', isMatch);
            btn.classList.toggle('btn-accent', !isMatch);
            btn.textContent = isMatch ? 'Selected ✓ — Pick Package ↓' : 'Book Now';
        }
    });

    packageLinks.forEach((link) => {
        const pkgId = link.dataset.packageId;
        link.href = `${instructorsBase}?package=${encodeURIComponent(pkgId)}&program=${encodeURIComponent(programName)}`;
    });

    if (banner && bannerName) {
        bannerName.textContent = programName;
        banner.hidden = false;
    }

    const url = new URL(window.location.href);
    url.searchParams.set('program', programName);
    window.history.replaceState({}, '', url.toString());

    if (shouldScroll && packagesSection) {
        packagesSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

programCards.forEach((card) => {
    const btn = card.querySelector('.select-program-btn');
    if (btn) {
        btn.addEventListener('click', () => {
            selectProgram(card.dataset.programName, true);
        });
    }
});

<?php if ($selectedProgram !== ''): ?>
if (packagesSection) {
    setTimeout(() => {
        packagesSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 150);
}
<?php endif; ?>
</script>
