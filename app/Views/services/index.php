<?php

use App\Core\Pricing;
use App\Core\View;

$pageTitle = 'Book a Session — Vipasa Yoga';
$pageCss = 'services';
$isAdmin = !empty($isAdmin) || \App\Core\Auth::hasRole('admin');
$portal = $isAdmin ? 'admin' : 'client';
$active = $isAdmin ? 'packages' : 'services';
$selectedProgram = trim((string) ($selectedProgram ?? ''));
$selectedYogaType = $selectedYogaType ?? null;
$instructorsBase = $instructorsBase ?? '/instructors';
$yogaTypes = $yogaTypes ?? [];
$serviceTypes = $serviceTypes ?? [];
$baseReferencePrice = (float) ($baseReferencePrice ?? 1000);

if (!$selectedYogaType && !empty($yogaTypes)) {
    $selectedYogaType = $yogaTypes[0];
    $selectedProgram = (string) $selectedYogaType['name'];
}
?>
<div class="services-page services-page--compact container page-enter">
    <?php if ($isAdmin): ?>
    <div class="card mb-4 flex items-center justify-between flex-wrap gap-2" style="max-width:980px;margin-inline:auto;padding:10px 16px;background:var(--surface-sunken);border:1px solid var(--border-subtle)">
        <div class="flex items-center gap-2 flex-wrap">
            <span class="badge badge-confirmed" style="font-size:0.72rem">Admin Edit Mode</span>
            <span class="text-muted" style="font-size:0.8rem">Edit, modify, or delete any Yoga Class, Session Package, or Tax.</span>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-primary btn-xs" id="inline-add-package-btn">+ Add Package</button>
            <a href="/admin/yoga-types" class="btn btn-secondary btn-xs">Manage Yoga Types</a>
            <a href="/admin/taxes" class="btn btn-secondary btn-xs">Taxes &amp; Quick Prices</a>
        </div>
    </div>
    <?php endif; ?>

    <div class="services-hero">
        <h1 class="services-hero__title">Choose a Session Package</h1>
        <p class="services-hero__subtitle" id="package-section-subtitle">
            <?= $selectedYogaType ? 'Showing prices for ' . View::e($selectedYogaType['name']) . '. Pick a package, then choose your instructor.' : 'Pick a package, then choose your instructor.' ?>
        </p>
    </div>

    <?php if (!empty($yogaTypes)): ?>
    <div class="card mb-5 flex items-center justify-between flex-wrap gap-3" id="selected-program-banner" style="max-width:980px;margin-inline:auto;padding:10px 16px;border-left:4px solid var(--color-accent);background:var(--surface-card)">
        <div class="flex items-center gap-2 flex-wrap">
            <span class="badge badge-confirmed" style="font-size:0.72rem">Yoga Class</span>
            <strong id="selected-program-name" style="font-size:0.95rem"><?= View::e($selectedYogaType['name'] ?? $selectedProgram) ?></strong>
            <?php if ($selectedYogaType): ?>
            <span id="selected-program-price" class="chip" style="font-size:0.76rem;font-weight:600">
                <?= View::e($selectedYogaType['currency']) ?> <?= number_format((float) $selectedYogaType['price'], 2) ?> / session
            </span>
            <?php endif; ?>
        </div>
        <div class="flex items-center gap-2">
            <label for="yoga-type-switcher" class="text-muted" style="font-size:0.78rem;white-space:nowrap">Change class:</label>
            <select id="yoga-type-switcher" class="form-group__control" style="padding:5px 10px;font-size:0.82rem;min-width:170px">
                <?php foreach ($yogaTypes as $yt): ?>
                <option value="<?= (int) $yt['id'] ?>"
                        data-name="<?= View::e($yt['name']) ?>"
                        data-price="<?= number_format((float) $yt['price'], 2, '.', '') ?>"
                        data-currency="<?= View::e($yt['currency'] ?? 'INR') ?>"
                        <?= $selectedYogaType && (int) $selectedYogaType['id'] === (int) $yt['id'] ? 'selected' : '' ?>>
                    <?= View::e($yt['name']) ?> (<?= View::e($yt['currency'] ?? 'INR') ?> <?= number_format((float) $yt['price'], 0) ?>)
                </option>
                <?php endforeach; ?>
            </select>
            <?php if ($isAdmin): ?>
            <button type="button" class="btn btn-secondary btn-xs" id="inline-edit-yoga-btn">Edit Class</button>
            <button type="button" class="btn btn-ghost btn-xs text-error" id="inline-delete-yoga-btn" title="Delete selected yoga class">
                <?= View::icon('trash', 'icon', 14) ?>
            </button>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div id="choose-package" style="max-width:980px;margin-inline:auto">
        <div class="flex items-center justify-between flex-wrap gap-2 mb-3">
            <span class="text-muted" style="font-size:0.82rem">Select any package below to continue to instructor &amp; slot selection.</span>
            <span class="chip" style="font-size:0.75rem"><?= count($packages) ?> packages</span>
        </div>

        <?php if (empty($packages)): ?>
        <p class="text-muted text-center">No packages are available right now. Please check back soon.</p>
        <?php else: ?>
        <div class="service-grid--compact">
            <?php foreach ($packages as $i => $package):
                $basePrice = (float) $package['price'];
                $displayPrice = Pricing::adjustedPackagePrice($basePrice, $selectedYogaType);
                $queryParts = ['package=' . (int) $package['id']];
                if ($selectedYogaType) {
                    $queryParts[] = 'yoga_type=' . (int) $selectedYogaType['id'];
                    $queryParts[] = 'program=' . urlencode((string) $selectedYogaType['name']);
                } elseif ($selectedProgram !== '') {
                    $queryParts[] = 'program=' . urlencode($selectedProgram);
                }
                $href = $instructorsBase . '?' . implode('&', $queryParts);
            ?>
            <div class="package-card package-card--compact package-option-card<?= !empty($package['is_featured']) && $i === 1 ? ' is-featured' : '' ?>"
                 data-package-id="<?= (int) $package['id'] ?>"
                 data-package='<?= View::e(json_encode($package)) ?>'
                 data-base-price="<?= number_format($basePrice, 2, '.', '') ?>"
                 data-currency="<?= View::e($package['currency']) ?>"
                 data-reveal data-reveal-delay="<?= ($i % 3) + 1 ?>">
                <?php if (!empty($package['is_featured']) && $i === 1): ?>
                <span class="package-card__ribbon">Most popular</span>
                <?php endif; ?>
                <div class="package-card__name">
                    <?= (int) $package['sessions_count'] ?> session<?= (int) $package['sessions_count'] > 1 ? 's' : '' ?>
                    <?php if ($isAdmin && empty($package['is_active'])): ?>
                    <span class="badge badge-cancelled" style="margin-left:6px;font-size:0.65rem">Inactive</span>
                    <?php endif; ?>
                </div>
                <h3><?= View::e($package['name']) ?></h3>
                <div class="package-card__price">
                    <span class="package-card__price-value js-pkg-price"><?= View::e($package['currency']) ?> <?= number_format($displayPrice, 2) ?></span>
                </div>
                <div class="text-muted js-pkg-rate-note" style="font-size:0.72rem;margin:-4px 0 6px;<?= $selectedYogaType ? '' : 'display:none' ?>">
                    <?= $selectedYogaType ? 'Rate for ' . View::e($selectedYogaType['name']) : '' ?>
                </div>
                <p class="text-muted package-card__desc"><?= View::e($package['description']) ?></p>
                <div class="package-card__features">
                    <div class="package-card__feature"><?= View::icon('check') ?> <?= (int) $package['duration_minutes'] ?> minutes per session</div>
                    <div class="package-card__feature"><?= View::icon('check') ?> Up to <?= (int) $package['max_participants'] ?> participant<?= (int) $package['max_participants'] > 1 ? 's' : '' ?></div>
                </div>
                <a href="<?= View::e($href) ?>" class="btn btn-accent btn-sm btn-block package-choose-btn" data-package-id="<?= (int) $package['id'] ?>">Choose instructor</a>
                <?php if ($isAdmin): ?>
                <div class="flex items-center justify-between gap-2 mt-2 pt-2" style="border-top:1px dashed var(--border-subtle)">
                    <button type="button" class="btn btn-secondary btn-xs inline-edit-pkg-btn" style="flex:1">Edit / Modify</button>
                    <button type="button" class="btn btn-ghost btn-xs text-error inline-delete-pkg-btn" data-id="<?= (int) $package['id'] ?>" data-name="<?= View::e($package['name']) ?>" title="Delete package">
                        <?= View::icon('trash', 'icon', 14) ?> Delete
                    </button>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script type="module">
const instructorsBase = <?= json_encode($instructorsBase) ?>;
const baseReferencePrice = <?= (float) $baseReferencePrice ?>;
const switcher = document.getElementById('yoga-type-switcher');
const bannerName = document.getElementById('selected-program-name');
const bannerPrice = document.getElementById('selected-program-price');
const pkgSubtitle = document.getElementById('package-section-subtitle');
const packageCards = document.querySelectorAll('.package-option-card');

function computeAdjustedPrice(basePrice, yogaPrice) {
    if (yogaPrice === null || Number.isNaN(yogaPrice)) return basePrice;
    if (baseReferencePrice <= 0) return yogaPrice;
    return Math.round((basePrice * (yogaPrice / baseReferencePrice)) * 100) / 100;
}

function applyYogaSelection(yogaTypeId, programName, yogaPrice, yogaCurrency) {
    packageCards.forEach((pkgCard) => {
        const pkgId = pkgCard.dataset.packageId;
        const basePrice = Number(pkgCard.dataset.basePrice || 0);
        const currency = pkgCard.dataset.currency || yogaCurrency;
        const adjusted = computeAdjustedPrice(basePrice, yogaPrice);

        const priceEl = pkgCard.querySelector('.js-pkg-price');
        if (priceEl) {
            priceEl.textContent = `${currency} ${adjusted.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        }

        const noteEl = pkgCard.querySelector('.js-pkg-rate-note');
        if (noteEl) {
            noteEl.textContent = `Rate for ${programName}`;
            noteEl.style.display = 'block';
        }

        const link = pkgCard.querySelector('.package-choose-btn');
        if (link) {
            const params = new URLSearchParams();
            params.set('package', pkgId);
            if (yogaTypeId) params.set('yoga_type', yogaTypeId);
            if (programName) params.set('program', programName);
            link.href = `${instructorsBase}?${params.toString()}`;
        }
    });

    if (bannerName) bannerName.textContent = programName;
    if (bannerPrice) bannerPrice.textContent = `${yogaCurrency} ${yogaPrice.toFixed(2)} / session`;
    if (pkgSubtitle) {
        pkgSubtitle.textContent = `Showing prices for ${programName}. Pick a package, then choose your instructor.`;
    }

    const url = new URL(window.location.href);
    if (yogaTypeId) url.searchParams.set('yoga_type', yogaTypeId);
    if (programName) url.searchParams.set('program', programName);
    window.history.replaceState({}, '', url.toString());
}

switcher?.addEventListener('change', () => {
    const opt = switcher.options[switcher.selectedIndex];
    if (!opt) return;
    applyYogaSelection(
        opt.value,
        opt.dataset.name || '',
        Number(opt.dataset.price || 0),
        opt.dataset.currency || 'INR'
    );
});
</script>

<?php if ($isAdmin): ?>
<!-- Admin Inline Package Edit/Add Modal -->
<div class="modal-overlay" id="inline-pkg-modal-overlay" style="display:none">
    <div class="modal modal-glass">
        <div class="modal__header">
            <div class="modal__title" id="inline-pkg-modal-title">Edit Package</div>
            <button type="button" class="modal__close" id="inline-pkg-modal-close" aria-label="Close">&times;</button>
        </div>
        <form id="inline-pkg-form">
            <input type="hidden" name="id" value="">
            <div class="modal__body flex flex-col gap-3">
                <div class="form-group">
                    <select name="service_type_id" class="form-group__control" required>
                        <?php foreach ($serviceTypes as $st): ?>
                        <option value="<?= (int) $st['id'] ?>"><?= View::e($st['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label class="form-group__label">Category</label>
                </div>
                <div class="form-group">
                    <input type="text" name="name" class="form-group__control" placeholder=" " required maxlength="150">
                    <label class="form-group__label">Package Name</label>
                </div>
                <div class="form-group">
                    <textarea name="description" class="form-group__control" placeholder=" " rows="2"></textarea>
                    <label class="form-group__label">Description</label>
                </div>
                <div class="flex gap-3 flex-wrap">
                    <div class="form-group" style="flex:1;min-width:100px">
                        <input type="number" name="sessions_count" class="form-group__control" placeholder=" " required min="1" value="1">
                        <label class="form-group__label">Sessions</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:100px">
                        <input type="number" name="duration_minutes" class="form-group__control" placeholder=" " required min="1" value="60">
                        <label class="form-group__label">Duration (min)</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:100px">
                        <input type="number" name="max_participants" class="form-group__control" placeholder=" " required min="1" value="1">
                        <label class="form-group__label">Max Participants</label>
                    </div>
                </div>
                <div class="flex gap-3 flex-wrap">
                    <div class="form-group" style="flex:1;min-width:120px">
                        <input type="number" name="price" class="form-group__control" placeholder=" " required min="0" step="0.01">
                        <label class="form-group__label">Base Price</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:90px">
                        <input type="text" name="currency" class="form-group__control" placeholder=" " required maxlength="3" value="INR" style="text-transform:uppercase">
                        <label class="form-group__label">Currency</label>
                    </div>
                </div>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" checked> Active</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_featured"> Featured</label>
                </div>
                <div class="form-group__error" id="inline-pkg-error"></div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn-ghost" id="inline-pkg-cancel">Cancel</button>
                <button type="submit" class="btn btn-primary" id="inline-pkg-submit">Save Package</button>
            </div>
        </form>
    </div>
</div>

<!-- Admin Inline Yoga Class Edit Modal -->
<div class="modal-overlay" id="inline-yoga-modal-overlay" style="display:none">
    <div class="modal modal-glass">
        <div class="modal__header">
            <div class="modal__title">Edit Yoga Class</div>
            <button type="button" class="modal__close" id="inline-yoga-modal-close" aria-label="Close">&times;</button>
        </div>
        <form id="inline-yoga-form">
            <input type="hidden" name="id" value="">
            <div class="modal__body flex flex-col gap-3">
                <div class="form-group">
                    <input type="text" name="name" class="form-group__control" placeholder=" " required maxlength="150">
                    <label class="form-group__label">Yoga Class Name</label>
                </div>
                <div class="flex gap-3 flex-wrap">
                    <div class="form-group" style="flex:1;min-width:120px">
                        <input type="number" name="price" class="form-group__control" placeholder=" " required min="0" step="0.01">
                        <label class="form-group__label">Class Price</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:90px">
                        <input type="text" name="currency" class="form-group__control" placeholder=" " required maxlength="3" value="INR" style="text-transform:uppercase">
                        <label class="form-group__label">Currency</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:100px">
                        <input type="number" name="duration_minutes" class="form-group__control" placeholder=" " required min="15" value="60">
                        <label class="form-group__label">Duration (min)</label>
                    </div>
                </div>
                <div class="form-group">
                    <textarea name="description" class="form-group__control" placeholder=" " rows="2"></textarea>
                    <label class="form-group__label">Description</label>
                </div>
                <div class="form-group">
                    <textarea name="details" class="form-group__control" placeholder=" " rows="2"></textarea>
                    <label class="form-group__label">Full Class Details</label>
                </div>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_active" checked> Active</label>
                <div class="form-group__error" id="inline-yoga-error"></div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn-ghost" id="inline-yoga-cancel">Cancel</button>
                <button type="submit" class="btn btn-primary" id="inline-yoga-submit">Save Yoga Class</button>
            </div>
        </form>
    </div>
</div>

<script type="module">
import { apiPost, apiPut } from '/assets/js/modules/api.js';
import toast from '/assets/js/modules/toast.js';

const allYogaTypes = <?= json_encode($yogaTypes) ?>;
const pkgOverlay = document.getElementById('inline-pkg-modal-overlay');
const pkgForm = document.getElementById('inline-pkg-form');
const pkgTitle = document.getElementById('inline-pkg-modal-title');
const pkgSubmit = document.getElementById('inline-pkg-submit');
const pkgError = document.getElementById('inline-pkg-error');

function openPkgModal(pkg) {
    pkgForm.reset();
    pkgError.textContent = '';
    if (pkg) {
        pkgTitle.textContent = 'Edit / Modify Package';
        pkgForm.id.value = pkg.id;
        pkgForm.service_type_id.value = pkg.service_type_id;
        pkgForm.name.value = pkg.name;
        pkgForm.description.value = pkg.description || '';
        pkgForm.sessions_count.value = pkg.sessions_count;
        pkgForm.duration_minutes.value = pkg.duration_minutes;
        pkgForm.max_participants.value = pkg.max_participants;
        pkgForm.price.value = pkg.price;
        pkgForm.currency.value = pkg.currency;
        pkgForm.is_active.checked = !!Number(pkg.is_active);
        pkgForm.is_featured.checked = !!Number(pkg.is_featured);
    } else {
        pkgTitle.textContent = 'Add Package';
        pkgForm.id.value = '';
        pkgForm.is_active.checked = true;
    }
    pkgOverlay.style.display = 'flex';
}
function closePkgModal() { pkgOverlay.style.display = 'none'; }

document.getElementById('inline-add-package-btn')?.addEventListener('click', () => openPkgModal(null));
document.getElementById('inline-pkg-modal-close')?.addEventListener('click', closePkgModal);
document.getElementById('inline-pkg-cancel')?.addEventListener('click', closePkgModal);
pkgOverlay?.addEventListener('click', (e) => { if (e.target === pkgOverlay) closePkgModal(); });

document.querySelectorAll('.inline-edit-pkg-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const pkg = JSON.parse(btn.closest('[data-package]').dataset.package);
        openPkgModal(pkg);
    });
});

document.querySelectorAll('.inline-delete-pkg-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
        if (!window.confirm(`Delete "${btn.dataset.name}" permanently?`)) return;
        try {
            const res = await apiPost(`/admin/packages/${btn.dataset.id}/delete`, {});
            toast.success(res?.message ?? 'Package deleted.');
            window.location.reload();
        } catch (err) {
            toast.error(err.message);
        }
    });
});

pkgForm?.addEventListener('submit', async (event) => {
    event.preventDefault();
    pkgError.textContent = '';
    pkgSubmit.classList.add('is-loading');
    pkgSubmit.disabled = true;
    const payload = {
        service_type_id: Number(pkgForm.service_type_id.value),
        name: pkgForm.name.value.trim(),
        description: pkgForm.description.value.trim(),
        sessions_count: Number(pkgForm.sessions_count.value),
        duration_minutes: Number(pkgForm.duration_minutes.value),
        max_participants: Number(pkgForm.max_participants.value),
        price: Number(pkgForm.price.value),
        currency: pkgForm.currency.value.trim().toUpperCase(),
        is_active: pkgForm.is_active.checked,
        is_featured: pkgForm.is_featured.checked,
    };
    try {
        if (pkgForm.id.value) {
            await apiPut(`/admin/packages/${pkgForm.id.value}`, payload);
        } else {
            await apiPost('/admin/packages', payload);
        }
        window.location.reload();
    } catch (err) {
        pkgError.textContent = err.message;
        toast.error(err.message);
    } finally {
        pkgSubmit.classList.remove('is-loading');
        pkgSubmit.disabled = false;
    }
});

// Inline Yoga Class edit/delete
const yogaOverlay = document.getElementById('inline-yoga-modal-overlay');
const yogaForm = document.getElementById('inline-yoga-form');
const yogaSubmit = document.getElementById('inline-yoga-submit');
const yogaError = document.getElementById('inline-yoga-error');
const switcherEl = document.getElementById('yoga-type-switcher');

function selectedYogaObj() {
    const id = Number(switcherEl?.value || 0);
    return allYogaTypes.find((y) => Number(y.id) === id) || null;
}

document.getElementById('inline-edit-yoga-btn')?.addEventListener('click', () => {
    const yt = selectedYogaObj();
    if (!yt) return;
    yogaError.textContent = '';
    yogaForm.id.value = yt.id;
    yogaForm.name.value = yt.name || '';
    yogaForm.price.value = yt.price ?? 1000;
    yogaForm.currency.value = yt.currency || 'INR';
    yogaForm.duration_minutes.value = yt.duration_minutes ?? 60;
    yogaForm.description.value = yt.description || '';
    yogaForm.details.value = yt.details || '';
    yogaForm.is_active.checked = !!Number(yt.is_active);
    yogaOverlay.style.display = 'flex';
});

function closeYogaModal() { yogaOverlay.style.display = 'none'; }
document.getElementById('inline-yoga-modal-close')?.addEventListener('click', closeYogaModal);
document.getElementById('inline-yoga-cancel')?.addEventListener('click', closeYogaModal);
yogaOverlay?.addEventListener('click', (e) => { if (e.target === yogaOverlay) closeYogaModal(); });

document.getElementById('inline-delete-yoga-btn')?.addEventListener('click', async () => {
    const yt = selectedYogaObj();
    if (!yt || !window.confirm(`Delete "${yt.name}" permanently?`)) return;
    try {
        const res = await apiPost(`/admin/yoga-types/${yt.id}/delete`, {});
        toast.success(res?.message ?? 'Yoga class deleted.');
        window.location.reload();
    } catch (err) {
        toast.error(err.message);
    }
});

yogaForm?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const yt = selectedYogaObj();
    if (!yt) return;
    yogaError.textContent = '';
    yogaSubmit.classList.add('is-loading');
    yogaSubmit.disabled = true;
    try {
        await apiPut(`/admin/yoga-types/${yogaForm.id.value}`, {
            name: yogaForm.name.value.trim(),
            tagline: yt.tagline || '',
            price: Number(yogaForm.price.value),
            currency: yogaForm.currency.value.trim().toUpperCase(),
            duration_minutes: Number(yogaForm.duration_minutes.value),
            level: yt.level || 'All Levels',
            session_format: yt.session_format || 'Live 1:1 / Group',
            sort_order: yt.sort_order ?? 0,
            description: yogaForm.description.value.trim(),
            details: yogaForm.details.value.trim(),
            image_path: yt.image_path || '',
            image_position: yt.image_position || 'center 25%',
            is_active: yogaForm.is_active.checked,
        });
        window.location.reload();
    } catch (err) {
        yogaError.textContent = err.message;
        toast.error(err.message);
    } finally {
        yogaSubmit.classList.remove('is-loading');
        yogaSubmit.disabled = false;
    }
});
</script>
<?php endif; ?>
