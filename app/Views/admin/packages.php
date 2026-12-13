<?php

use App\Core\View;

$pageTitle = 'Manage Packages — Vipasa Yoga';
$pageCss = 'services';
$portal = 'admin';
$active = 'packages';
?>
<div class="container" style="padding-block:var(--space-8) var(--space-16)">
    <div class="flex gap-2 flex-wrap mb-5" style="padding-bottom:var(--space-3);border-bottom:1px solid var(--border-subtle)">
        <a href="/admin/packages" class="btn btn-sm btn-primary">Session Packages</a>
        <a href="/admin/yoga-types" class="btn btn-sm btn-secondary">Yoga Types &amp; Prices</a>
        <a href="/admin/taxes" class="btn btn-sm btn-secondary">Taxes &amp; Quick Prices</a>
    </div>

    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div class="services-hero" style="margin:0;text-align:left">
            <h1 class="services-hero__title" style="margin:0">Manage Packages</h1>
            <p class="services-hero__subtitle" style="margin:0">View, add, edit, modify, and delete all session packages and categories shown in the booking flow.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-secondary btn-sm" id="add-service-type-btn">+ Add Category</button>
            <button type="button" class="btn btn-primary btn-sm" id="add-package-btn">+ Add Package</button>
        </div>
    </div>

    <?php if (empty($packages)): ?>
    <p class="text-muted text-center">No packages yet.</p>
    <?php else: ?>
    <!-- .admin-tile-grid (pages/services.css, loaded here via $pageCss)
         lays these out up to 4-up, stepping down as the content area narrows. -->
    <div class="admin-tile-grid">
        <?php foreach ($packages as $package): ?>
        <div class="card admin-tile" data-package='<?= View::e(json_encode($package)) ?>'>
            <div class="admin-tile__name">
                <?= View::e($package['name']) ?>
            </div>
            <?php if ($package['is_featured'] || !$package['is_active']): ?>
            <div class="admin-tile__badges">
                <?php if ($package['is_featured']): ?><span class="badge badge-confirmed">Featured</span><?php endif; ?>
                <?php if (!$package['is_active']): ?><span class="badge badge-cancelled">Inactive</span><?php endif; ?>
            </div>
            <?php endif; ?>
            <ul class="admin-tile__meta">
                <li><?= View::e($package['service_type_name']) ?></li>
                <li><?= (int) $package['sessions_count'] ?> session(s) · <?= (int) $package['duration_minutes'] ?> min</li>
                <li>Up to <?= (int) $package['max_participants'] ?> participant(s)</li>
                <?php if (!empty($package['description'])): ?>
                <li style="margin-top:4px;font-size:0.78rem"><?= View::e($package['description']) ?></li>
                <?php endif; ?>
            </ul>
            <div class="admin-tile__price">
                <?= View::e($package['currency']) ?> <?= number_format((float) $package['price'], 2) ?>
            </div>
            <div class="admin-tile__actions">
                <button type="button" class="btn btn-secondary btn-sm edit-package-btn">Edit</button>
                <button type="button" class="btn btn-ghost btn-sm toggle-active-btn" data-id="<?= (int) $package['id'] ?>">
                    <?= $package['is_active'] ? 'Deactivate' : 'Activate' ?>
                </button>
                <button type="button" class="btn btn-ghost btn-sm admin-tile__delete delete-package-btn"
                        data-id="<?= (int) $package['id'] ?>" data-name="<?= View::e($package['name']) ?>"
                        title="Delete package" aria-label="Delete <?= View::e($package['name']) ?>">
                    <?= View::icon('trash', 'icon', 15) ?>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Service Categories CRUD -->
    <div class="card mt-8" style="padding:20px 24px">
        <div class="flex items-center justify-between flex-wrap gap-2 mb-4">
            <div>
                <h2 style="font-size:1.05rem;font-weight:700;margin:0">Session Categories (Service Types)</h2>
                <p class="text-muted" style="margin:2px 0 0;font-size:0.8rem">Edit, add, or delete package categories (One to One, Group, Weekly, Monthly, Custom).</p>
            </div>
            <button type="button" class="btn btn-secondary btn-xs" id="add-service-type-btn-2">+ Add Category</button>
        </div>
        <div class="dashboard-table-container">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($serviceTypes as $st): ?>
                    <tr data-service-type='<?= View::e(json_encode($st)) ?>'>
                        <td style="font-weight:600"><?= View::e($st['name']) ?></td>
                        <td class="text-muted" style="font-size:0.84rem"><?= View::e($st['description'] ?? '—') ?></td>
                        <td><?= (int) ($st['sort_order'] ?? 0) ?></td>
                        <td><span class="badge <?= !empty($st['is_active']) ? 'badge-confirmed' : 'badge-cancelled' ?>"><?= !empty($st['is_active']) ? 'Active' : 'Inactive' ?></span></td>
                        <td style="text-align:right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" class="btn btn-secondary btn-xs edit-service-type-btn">Edit</button>
                                <button type="button" class="btn btn-ghost btn-xs text-error delete-service-type-btn" data-id="<?= (int) $st['id'] ?>" data-name="<?= View::e($st['name']) ?>" title="Delete category">
                                    <?= View::icon('trash', 'icon', 14) ?>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add / Edit Service Type Modal -->
<div class="modal-overlay" id="service-type-modal-overlay" style="display:none">
    <div class="modal modal-glass">
        <div class="modal__header">
            <div class="modal__title" id="service-type-modal-title">Add Category</div>
            <button type="button" class="modal__close" id="service-type-modal-close" aria-label="Close">&times;</button>
        </div>
        <form id="service-type-form">
            <input type="hidden" name="id" value="">
            <div class="modal__body flex flex-col gap-4">
                <div class="form-group">
                    <input type="text" name="name" class="form-group__control" placeholder=" " required maxlength="120">
                    <label class="form-group__label">Category Name</label>
                </div>
                <div class="form-group">
                    <textarea name="description" class="form-group__control" placeholder=" " rows="2"></textarea>
                    <label class="form-group__label">Description (optional)</label>
                </div>
                <div class="flex gap-3 items-center">
                    <div class="form-group" style="width:120px">
                        <input type="number" name="sort_order" class="form-group__control" placeholder=" " min="0" value="0">
                        <label class="form-group__label">Order</label>
                    </div>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" checked> Active</label>
                </div>
                <div class="form-group__error" id="service-type-form-error"></div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn-ghost" id="service-type-modal-cancel">Cancel</button>
                <button type="submit" class="btn btn-primary" id="service-type-submit-btn">Save Category</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="package-modal-overlay" style="display:none">
    <div class="modal modal-glass">
        <div class="modal__header">
            <div class="modal__title" id="package-modal-title">Add Package</div>
            <button type="button" class="modal__close" id="package-modal-close" aria-label="Close">&times;</button>
        </div>
        <form id="package-form">
            <input type="hidden" name="id" value="">
            <div class="modal__body flex flex-col gap-4">
                <div class="form-group">
                    <select name="service_type_id" id="package-service-type" class="form-group__control" required>
                        <?php foreach ($serviceTypes as $serviceType): ?>
                        <option value="<?= (int) $serviceType['id'] ?>"><?= View::e($serviceType['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label class="form-group__label">Service type</label>
                </div>
                <div class="form-group">
                    <input type="text" name="name" class="form-group__control" placeholder=" " required maxlength="150">
                    <label class="form-group__label">Package name</label>
                </div>
                <div class="form-group">
                    <textarea name="description" class="form-group__control" placeholder=" " rows="2"></textarea>
                    <label class="form-group__label">Description (optional)</label>
                </div>
                <div class="flex gap-3 flex-wrap">
                    <div class="form-group" style="flex:1;min-width:120px">
                        <input type="number" name="sessions_count" class="form-group__control" placeholder=" " required min="1" value="1">
                        <label class="form-group__label">Sessions</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:120px">
                        <input type="number" name="duration_minutes" class="form-group__control" placeholder=" " required min="1" value="60">
                        <label class="form-group__label">Duration (min)</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:120px">
                        <input type="number" name="max_participants" class="form-group__control" placeholder=" " required min="1" value="1">
                        <label class="form-group__label">Max participants</label>
                    </div>
                </div>
                <div class="flex gap-3 flex-wrap">
                    <div class="form-group" style="flex:1;min-width:120px">
                        <input type="number" name="price" class="form-group__control" placeholder=" " required min="0" step="0.01">
                        <label class="form-group__label">Price</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:120px">
                        <input type="text" name="currency" class="form-group__control" placeholder=" " required maxlength="3" value="INR" style="text-transform:uppercase">
                        <label class="form-group__label">Currency</label>
                    </div>
                </div>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" checked> Active</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_featured"> Featured (shows on public Services page)</label>
                </div>
                <div class="form-group__error" id="package-form-error"></div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn-ghost" id="package-modal-cancel">Cancel</button>
                <button type="submit" class="btn btn-primary" id="package-submit-btn">Save Package</button>
            </div>
        </form>
    </div>
</div>

<script type="module">
import { apiPost, apiPut } from '/assets/js/modules/api.js';
import toast from '/assets/js/modules/toast.js';

const overlay = document.getElementById('package-modal-overlay');
const form = document.getElementById('package-form');
const title = document.getElementById('package-modal-title');
const submitBtn = document.getElementById('package-submit-btn');
const errorBox = document.getElementById('package-form-error');

function openModal(pkg) {
    form.reset();
    errorBox.textContent = '';
    if (pkg) {
        title.textContent = 'Edit Package';
        form.id.value = pkg.id;
        form.service_type_id.value = pkg.service_type_id;
        form.name.value = pkg.name;
        form.description.value = pkg.description || '';
        form.sessions_count.value = pkg.sessions_count;
        form.duration_minutes.value = pkg.duration_minutes;
        form.max_participants.value = pkg.max_participants;
        form.price.value = pkg.price;
        form.currency.value = pkg.currency;
        form.is_active.checked = !!Number(pkg.is_active);
        form.is_featured.checked = !!Number(pkg.is_featured);
    } else {
        title.textContent = 'Add Package';
        form.id.value = '';
    }
    overlay.style.display = 'flex';
}

function closeModal() {
    overlay.style.display = 'none';
}

document.getElementById('add-package-btn').addEventListener('click', () => openModal(null));
document.getElementById('package-modal-close').addEventListener('click', closeModal);
document.getElementById('package-modal-cancel').addEventListener('click', closeModal);
overlay.addEventListener('click', (e) => { if (e.target === overlay) closeModal(); });

document.querySelectorAll('.edit-package-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const pkg = JSON.parse(btn.closest('[data-package]').dataset.package);
        openModal(pkg);
    });
});

document.querySelectorAll('.toggle-active-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
        btn.classList.add('is-loading');
        btn.disabled = true;
        try {
            await apiPost(`/admin/packages/${btn.dataset.id}/toggle-active`, {});
            window.location.reload();
        } catch (err) {
            toast.error(err.message);
            btn.classList.remove('is-loading');
            btn.disabled = false;
        }
    });
});

/* Delete is permanent, so it asks first. The server refuses any package that
   has bookings against it (bookings.package_id is ON DELETE RESTRICT) and
   returns the reason, which lands in the error toast. */
document.querySelectorAll('.delete-package-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const name = btn.dataset.name || 'this package';
        if (!window.confirm(`Delete "${name}" permanently?`)) return;
        btn.classList.add('is-loading');
        btn.disabled = true;
        try {
            const res = await apiPost(`/admin/packages/${btn.dataset.id}/delete`, {});
            toast.success(res?.message ?? 'Package deleted.');
            window.location.reload();
        } catch (err) {
            toast.error(err.message);
            btn.classList.remove('is-loading');
            btn.disabled = false;
        }
    });
});

// Service Category modal & CRUD
const stOverlay = document.getElementById('service-type-modal-overlay');
const stForm = document.getElementById('service-type-form');
const stTitle = document.getElementById('service-type-modal-title');
const stSubmit = document.getElementById('service-type-submit-btn');
const stError = document.getElementById('service-type-form-error');

function openStModal(st) {
    stForm.reset();
    stError.textContent = '';
    if (st) {
        stTitle.textContent = 'Edit Category';
        stForm.id.value = st.id;
        stForm.name.value = st.name || '';
        stForm.description.value = st.description || '';
        stForm.sort_order.value = st.sort_order ?? 0;
        stForm.is_active.checked = !!Number(st.is_active);
    } else {
        stTitle.textContent = 'Add Category';
        stForm.id.value = '';
        stForm.is_active.checked = true;
    }
    stOverlay.style.display = 'flex';
}
function closeStModal() { stOverlay.style.display = 'none'; }

document.getElementById('add-service-type-btn')?.addEventListener('click', () => openStModal(null));
document.getElementById('add-service-type-btn-2')?.addEventListener('click', () => openStModal(null));
document.getElementById('service-type-modal-close')?.addEventListener('click', closeStModal);
document.getElementById('service-type-modal-cancel')?.addEventListener('click', closeStModal);
stOverlay?.addEventListener('click', (e) => { if (e.target === stOverlay) closeStModal(); });

document.querySelectorAll('.edit-service-type-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const st = JSON.parse(btn.closest('[data-service-type]').dataset.serviceType);
        openStModal(st);
    });
});

document.querySelectorAll('.delete-service-type-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
        if (!window.confirm(`Delete category "${btn.dataset.name}"?`)) return;
        try {
            const res = await apiPost(`/admin/service-types/${btn.dataset.id}/delete`, {});
            toast.success(res?.message ?? 'Category deleted.');
            window.location.reload();
        } catch (err) {
            toast.error(err.message);
        }
    });
});

stForm?.addEventListener('submit', async (event) => {
    event.preventDefault();
    stError.textContent = '';
    stSubmit.classList.add('is-loading');
    stSubmit.disabled = true;
    const payload = {
        name: stForm.name.value.trim(),
        description: stForm.description.value.trim(),
        sort_order: Number(stForm.sort_order.value || 0),
        is_active: stForm.is_active.checked,
    };
    try {
        if (stForm.id.value) {
            await apiPut(`/admin/service-types/${stForm.id.value}`, payload);
        } else {
            await apiPost('/admin/service-types', payload);
        }
        window.location.reload();
    } catch (err) {
        stError.textContent = err.message;
        toast.error(err.message);
    } finally {
        stSubmit.classList.remove('is-loading');
        stSubmit.disabled = false;
    }
});

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    errorBox.textContent = '';
    submitBtn.classList.add('is-loading');
    submitBtn.disabled = true;

    const payload = {
        service_type_id: Number(form.service_type_id.value),
        name: form.name.value.trim(),
        description: form.description.value.trim(),
        sessions_count: Number(form.sessions_count.value),
        duration_minutes: Number(form.duration_minutes.value),
        max_participants: Number(form.max_participants.value),
        price: Number(form.price.value),
        currency: form.currency.value.trim().toUpperCase(),
        is_active: form.is_active.checked,
        is_featured: form.is_featured.checked,
    };

    try {
        if (form.id.value) {
            await apiPut(`/admin/packages/${form.id.value}`, payload);
        } else {
            await apiPost('/admin/packages', payload);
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
