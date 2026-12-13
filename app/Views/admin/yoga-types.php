<?php

use App\Core\View;

$pageTitle = 'Manage Yoga Types — Vipasa Yoga Admin';
$pageCss = 'services';
$portal = 'admin';
$active = 'yoga-types';
$defaultCurrency = $defaultCurrency ?? 'INR';
$presetImages = $presetImages ?? [];
?>
<div class="container" style="padding-block:var(--space-8) var(--space-16)">
    <div class="flex gap-2 flex-wrap mb-5" style="padding-bottom:var(--space-3);border-bottom:1px solid var(--border-subtle)">
        <a href="/admin/packages" class="btn btn-sm btn-secondary">Session Packages</a>
        <a href="/admin/yoga-types" class="btn btn-sm btn-primary">Yoga Types &amp; Prices</a>
        <a href="/admin/taxes" class="btn btn-sm btn-secondary">Taxes &amp; Quick Prices</a>
    </div>

    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div class="services-hero" style="margin:0;text-align:left">
            <h1 class="services-hero__title" style="margin:0">Manage Yoga Types &amp; Prices</h1>
            <p class="services-hero__subtitle" style="margin:0">View, add, edit, and delete yoga classes, details, and prices shown in the user dashboard. Website frontpage remains unchanged.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="/admin/taxes" class="btn btn-secondary btn-sm">Taxes &amp; Quick Prices</a>
            <button type="button" class="btn btn-primary btn-sm" id="add-yoga-btn">+ Add New Yoga Type</button>
        </div>
    </div>

    <?php if (empty($yogaTypes)): ?>
    <p class="text-muted text-center">No yoga types configured yet. Click "+ Add New Yoga Type" to create one.</p>
    <?php else: ?>
    <div class="admin-tile-grid">
        <?php foreach ($yogaTypes as $yt): ?>
        <div class="card admin-tile" data-yoga='<?= View::e(json_encode($yt)) ?>'>
            <?php if (!empty($yt['image_path'])): ?>
            <div style="margin:calc(-1 * var(--space-5)) calc(-1 * var(--space-5)) var(--space-2);height:155px;overflow:hidden;border-radius:var(--radius-lg) var(--radius-lg) 0 0;background:var(--surface-sunken,#f1f5f9);position:relative;display:flex;align-items:center;justify-content:center">
                <img src="<?= View::e($yt['image_path']) ?>" alt="" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;filter:blur(14px);transform:scale(1.15);opacity:0.28" loading="lazy">
                <img src="<?= View::e($yt['image_path']) ?>" alt="<?= View::e($yt['name']) ?>" style="position:relative;z-index:1;width:100%;height:100%;object-fit:contain" loading="lazy">
            </div>
            <?php endif; ?>

            <div class="admin-tile__name"><?= View::e($yt['name']) ?></div>

            <div class="admin-tile__badges">
                <?php if ((int) $yt['is_active']): ?>
                <span class="badge badge-confirmed">Active in Dashboard</span>
                <?php else: ?>
                <span class="badge badge-cancelled">Inactive</span>
                <?php endif; ?>
                <span class="chip" style="font-size:0.7rem"><?= (int) ($yt['duration_minutes'] ?? 60) ?> min</span>
            </div>

            <?php if (!empty($yt['tagline'])): ?>
            <div style="font-size:0.78rem;font-weight:600;color:var(--color-primary)"><?= View::e($yt['tagline']) ?></div>
            <?php endif; ?>

            <ul class="admin-tile__meta">
                <li><strong>Level:</strong> <?= View::e($yt['level'] ?: 'All Levels') ?></li>
                <li><strong>Format:</strong> <?= View::e($yt['session_format'] ?: 'Live 1:1 / Group') ?></li>
                <?php if (!empty($yt['description'])): ?>
                <li style="margin-top:4px"><?= View::e($yt['description']) ?></li>
                <?php endif; ?>
                <?php if (!empty($yt['details'])): ?>
                <li style="margin-top:4px;font-size:0.76rem;background:var(--surface-sunken);padding:6px 8px;border-radius:var(--radius-md);color:var(--text-secondary)"><?= View::e($yt['details']) ?></li>
                <?php endif; ?>
            </ul>

            <div class="admin-tile__price" style="font-size:1.15rem;color:var(--color-primary);margin-top:6px">
                <?= View::e($yt['currency'] ?? 'INR') ?> <?= number_format((float) ($yt['price'] ?? 0), 2) ?>
                <span class="text-muted" style="font-size:0.75rem;font-weight:400">/ session</span>
            </div>

            <div class="admin-tile__actions">
                <button type="button" class="btn btn-secondary btn-sm edit-yoga-btn">Edit</button>
                <button type="button" class="btn btn-ghost btn-sm toggle-yoga-btn" data-id="<?= (int) $yt['id'] ?>">
                    <?= (int) $yt['is_active'] ? 'Deactivate' : 'Activate' ?>
                </button>
                <button type="button" class="btn btn-ghost btn-sm admin-tile__delete delete-yoga-btn"
                        data-id="<?= (int) $yt['id'] ?>" data-name="<?= View::e($yt['name']) ?>"
                        title="Delete yoga type" aria-label="Delete <?= View::e($yt['name']) ?>">
                    <?= View::icon('trash', 'icon', 15) ?>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<div class="modal-overlay" id="yoga-modal-overlay" style="display:none">
    <div class="modal modal-glass" style="max-width:600px">
        <div class="modal__header">
            <div class="modal__title" id="yoga-modal-title">Add Yoga Type</div>
            <button type="button" class="modal__close" id="yoga-modal-close" aria-label="Close">&times;</button>
        </div>
        <form id="yoga-form" enctype="multipart/form-data">
            <input type="hidden" name="id" value="">
            <div class="modal__body flex flex-col gap-3" style="max-height:72vh;overflow-y:auto">
                <div class="flex gap-3 flex-wrap">
                    <div class="form-group" style="flex:2;min-width:200px">
                        <input type="text" name="name" class="form-group__control" placeholder=" " required maxlength="150">
                        <label class="form-group__label">Yoga Type Name (e.g. Face Yoga)</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:140px">
                        <input type="text" name="tagline" class="form-group__control" placeholder=" " maxlength="200">
                        <label class="form-group__label">Tagline / Subtitle</label>
                    </div>
                </div>

                <div class="flex gap-3 flex-wrap">
                    <div class="form-group" style="flex:1;min-width:120px">
                        <input type="number" name="price" class="form-group__control" placeholder=" " required min="0" step="0.01" value="1000">
                        <label class="form-group__label">Class Price</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:90px">
                        <input type="text" name="currency" class="form-group__control" placeholder=" " required maxlength="3" value="<?= View::e($defaultCurrency) ?>" style="text-transform:uppercase">
                        <label class="form-group__label">Currency</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:110px">
                        <input type="number" name="duration_minutes" class="form-group__control" placeholder=" " required min="15" value="60">
                        <label class="form-group__label">Duration (min)</label>
                    </div>
                </div>

                <div class="flex gap-3 flex-wrap">
                    <div class="form-group" style="flex:1;min-width:150px">
                        <input type="text" name="level" class="form-group__control" placeholder=" " maxlength="60" value="All Levels">
                        <label class="form-group__label">Level (e.g. Kids, All Levels)</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:150px">
                        <input type="text" name="session_format" class="form-group__control" placeholder=" " maxlength="80" value="Live 1:1 / Group">
                        <label class="form-group__label">Session Format</label>
                    </div>
                    <div class="form-group" style="width:100px">
                        <input type="number" name="sort_order" class="form-group__control" placeholder=" " min="0" value="0">
                        <label class="form-group__label">Order</label>
                    </div>
                </div>

                <div class="form-group">
                    <textarea name="description" class="form-group__control" placeholder=" " rows="2"></textarea>
                    <label class="form-group__label">Short Description</label>
                </div>

                <div class="form-group">
                    <textarea name="details" class="form-group__control" placeholder=" " rows="3"></textarea>
                    <label class="form-group__label">Full Class Details (benefits, focus areas, what's included)</label>
                </div>

                <div style="background:var(--surface-sunken);padding:12px;border-radius:var(--radius-md);border:1px solid var(--border-subtle)">
                    <div style="font-size:0.8rem;font-weight:600;margin-bottom:8px">Class Image</div>
                    <div class="flex gap-3 flex-wrap items-center mb-2">
                        <select id="preset-image-select" class="form-group__control" style="flex:1;min-width:180px">
                            <option value="">-- Pick existing studio image --</option>
                            <?php foreach ($presetImages as $path => $label): ?>
                            <option value="<?= View::e($path) ?>"><?= View::e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label class="btn btn-secondary btn-sm" style="cursor:pointer">
                            Upload Image
                            <input type="file" name="image" id="yoga-image-file" accept="image/jpeg,image/png,image/webp" style="display:none">
                        </label>
                    </div>
                    <div class="flex gap-3 items-center">
                        <input type="text" name="image_path" id="yoga-image-path" class="form-group__control" placeholder="/assets/img/programs/face-yoga.webp" style="flex:1">
                        <img id="yoga-image-preview" src="/assets/img/client/pose-side-stretch.webp" alt="" style="width:56px;height:38px;object-fit:cover;border-radius:6px;border:1px solid var(--border-subtle)">
                    </div>
                    <div id="yoga-upload-filename" class="text-muted" style="font-size:0.75rem;margin-top:4px"></div>
                </div>

                <div class="flex gap-4 items-center">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" checked> Active (visible in user dashboard)</label>
                </div>
                <div class="form-group__error" id="yoga-form-error"></div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn-ghost" id="yoga-modal-cancel">Cancel</button>
                <button type="submit" class="btn btn-primary" id="yoga-submit-btn">Save Yoga Type</button>
            </div>
        </form>
    </div>
</div>

<script type="module">
import { apiPost } from '/assets/js/modules/api.js';
import toast from '/assets/js/modules/toast.js';

const overlay = document.getElementById('yoga-modal-overlay');
const form = document.getElementById('yoga-form');
const title = document.getElementById('yoga-modal-title');
const submitBtn = document.getElementById('yoga-submit-btn');
const errorBox = document.getElementById('yoga-form-error');
const presetSelect = document.getElementById('preset-image-select');
const imagePathInput = document.getElementById('yoga-image-path');
const imageFileInput = document.getElementById('yoga-image-file');
const imagePreview = document.getElementById('yoga-image-preview');
const uploadFilename = document.getElementById('yoga-upload-filename');

function openModal(yt) {
    form.reset();
    errorBox.textContent = '';
    uploadFilename.textContent = '';
    if (yt) {
        title.textContent = 'Edit Yoga Type';
        form.id.value = yt.id;
        form.name.value = yt.name || '';
        form.tagline.value = yt.tagline || '';
        form.price.value = yt.price ?? 1000;
        form.currency.value = yt.currency || 'INR';
        form.duration_minutes.value = yt.duration_minutes ?? 60;
        form.level.value = yt.level || 'All Levels';
        form.session_format.value = yt.session_format || 'Live 1:1 / Group';
        form.sort_order.value = yt.sort_order ?? 0;
        form.description.value = yt.description || '';
        form.details.value = yt.details || '';
        imagePathInput.value = yt.image_path || '';
        imagePreview.src = yt.image_path || '/assets/img/client/pose-side-stretch.webp';
        presetSelect.value = yt.image_path || '';
        form.is_active.checked = !!Number(yt.is_active);
    } else {
        title.textContent = 'Add New Yoga Type';
        form.id.value = '';
        imagePathInput.value = '/assets/img/client/pose-side-stretch.webp';
        imagePreview.src = '/assets/img/client/pose-side-stretch.webp';
        form.is_active.checked = true;
    }
    overlay.style.display = 'flex';
}

function closeModal() {
    overlay.style.display = 'none';
}

presetSelect.addEventListener('change', () => {
    if (presetSelect.value) {
        imagePathInput.value = presetSelect.value;
        imagePreview.src = presetSelect.value;
    }
});

imagePathInput.addEventListener('input', () => {
    if (imagePathInput.value.trim()) {
        imagePreview.src = imagePathInput.value.trim();
    }
});

imageFileInput.addEventListener('change', () => {
    const file = imageFileInput.files?.[0];
    if (file) {
        uploadFilename.textContent = 'Selected file: ' + file.name;
        const reader = new FileReader();
        reader.onload = (e) => { imagePreview.src = e.target.result; };
        reader.readAsDataURL(file);
    }
});

document.getElementById('add-yoga-btn').addEventListener('click', () => openModal(null));
document.getElementById('yoga-modal-close').addEventListener('click', closeModal);
document.getElementById('yoga-modal-cancel').addEventListener('click', closeModal);
overlay.addEventListener('click', (e) => { if (e.target === overlay) closeModal(); });

document.querySelectorAll('.edit-yoga-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const yt = JSON.parse(btn.closest('[data-yoga]').dataset.yoga);
        openModal(yt);
    });
});

document.querySelectorAll('.toggle-yoga-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
        btn.classList.add('is-loading');
        btn.disabled = true;
        try {
            await apiPost(`/admin/yoga-types/${btn.dataset.id}/toggle-active`, {});
            window.location.reload();
        } catch (err) {
            toast.error(err.message);
            btn.classList.remove('is-loading');
            btn.disabled = false;
        }
    });
});

document.querySelectorAll('.delete-yoga-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const name = btn.dataset.name || 'this yoga type';
        if (!window.confirm(`Delete "${name}" permanently?`)) return;
        btn.classList.add('is-loading');
        btn.disabled = true;
        try {
            const res = await apiPost(`/admin/yoga-types/${btn.dataset.id}/delete`, {});
            toast.success(res?.message ?? 'Deleted.');
            window.location.reload();
        } catch (err) {
            toast.error(err.message);
            btn.classList.remove('is-loading');
            btn.disabled = false;
        }
    });
});

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    errorBox.textContent = '';
    submitBtn.classList.add('is-loading');
    submitBtn.disabled = true;

    const fd = new FormData();
    fd.append('name', form.name.value.trim());
    fd.append('tagline', form.tagline.value.trim());
    fd.append('price', form.price.value);
    fd.append('currency', form.currency.value.trim().toUpperCase());
    fd.append('duration_minutes', form.duration_minutes.value);
    fd.append('level', form.level.value.trim());
    fd.append('session_format', form.session_format.value.trim());
    fd.append('sort_order', form.sort_order.value || '0');
    fd.append('description', form.description.value.trim());
    fd.append('details', form.details.value.trim());
    fd.append('image_path', imagePathInput.value.trim());
    fd.append('is_active', form.is_active.checked ? '1' : '0');
    if (imageFileInput.files?.[0]) {
        fd.append('image', imageFileInput.files[0]);
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const url = form.id.value
        ? `/admin/yoga-types/${form.id.value}/update`
        : '/admin/yoga-types';

    try {
        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'X-CSRF-Token': csrfToken },
            body: fd,
        });
        const data = await response.json();
        if (!response.ok) {
            throw new Error(data?.message || 'Could not save yoga type.');
        }
        window.location.reload();
    } catch (err) {
        errorBox.textContent = err.message;
        toast.error(err.message);
    } finally {
        submitBtn.classList.remove('is-loading');
        submitBtn.disabled = false;
    }
});
</script>
