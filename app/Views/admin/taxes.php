<?php

use App\Core\View;

$pageTitle = 'Taxes & Price Manager — Vipasa Yoga Admin';
$pageCss = 'services';
$portal = 'admin';
$active = 'taxes';
$defaultCurrency = $defaultCurrency ?? 'INR';
?>
<div class="container" style="padding-block:var(--space-8) var(--space-16)">
    <div class="flex gap-2 flex-wrap mb-5" style="padding-bottom:var(--space-3);border-bottom:1px solid var(--border-subtle)">
        <a href="/admin/packages" class="btn btn-sm btn-secondary">Session Packages</a>
        <a href="/admin/yoga-types" class="btn btn-sm btn-secondary">Yoga Types &amp; Prices</a>
        <a href="/admin/taxes" class="btn btn-sm btn-primary">Taxes &amp; Quick Prices</a>
    </div>

    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div class="services-hero" style="margin:0;text-align:left">
            <h1 class="services-hero__title" style="margin:0">Taxes &amp; Price Manager</h1>
            <p class="services-hero__subtitle" style="margin:0">View, add, edit, and delete platform taxes and quickly modify all Yoga Type &amp; Package prices.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="/admin/yoga-types" class="btn btn-secondary btn-sm">Full Yoga Types</a>
            <a href="/admin/packages" class="btn btn-secondary btn-sm">Full Packages</a>
            <button type="button" class="btn btn-primary btn-sm" id="add-tax-btn">+ Add Tax Rule</button>
        </div>
    </div>

    <!-- Section 1: Taxes CRUD -->
    <div class="card mb-8" style="padding:20px 24px">
        <div class="flex items-center justify-between flex-wrap gap-2 mb-4">
            <div>
                <h2 style="font-size:1.1rem;font-weight:700;margin:0">Tax Rules</h2>
                <p class="text-muted" style="margin:2px 0 0;font-size:0.82rem">All active taxes are applied automatically during booking checkout and shown on invoices.</p>
            </div>
        </div>

        <?php if (empty($taxes)): ?>
        <p class="text-muted">No tax rules added yet. Click "+ Add Tax Rule" to add GST or service tax.</p>
        <?php else: ?>
        <div class="dashboard-table-container">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Tax Name</th>
                        <th>Type</th>
                        <th>Rate / Amount</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($taxes as $tax): ?>
                    <tr data-tax='<?= View::e(json_encode($tax)) ?>'>
                        <td style="font-weight:600"><?= View::e($tax['name']) ?></td>
                        <td><?= $tax['tax_type'] === 'flat' ? 'Flat Amount' : 'Percentage (%)' ?></td>
                        <td style="font-weight:700;color:var(--color-primary)">
                            <?= $tax['tax_type'] === 'flat' ? View::e($defaultCurrency) . ' ' . number_format((float) $tax['rate'], 2) : number_format((float) $tax['rate'], 2) . '%' ?>
                        </td>
                        <td class="text-muted" style="font-size:0.85rem"><?= View::e($tax['description'] ?? '—') ?></td>
                        <td>
                            <?php if ((int) $tax['is_active']): ?>
                            <span class="badge badge-confirmed">Active</span>
                            <?php else: ?>
                            <span class="badge badge-cancelled">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" class="btn btn-secondary btn-xs edit-tax-btn">Edit</button>
                                <button type="button" class="btn btn-ghost btn-xs toggle-tax-btn" data-id="<?= (int) $tax['id'] ?>">
                                    <?= (int) $tax['is_active'] ? 'Deactivate' : 'Activate' ?>
                                </button>
                                <button type="button" class="btn btn-ghost btn-xs text-error delete-tax-btn" data-id="<?= (int) $tax['id'] ?>" data-name="<?= View::e($tax['name']) ?>" title="Delete tax">
                                    <?= View::icon('trash', 'icon', 14) ?>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- Section 2: Quick Price Modification for Yoga Types -->
    <div class="card mb-8" style="padding:20px 24px">
        <div class="flex items-center justify-between flex-wrap gap-2 mb-4">
            <div>
                <h2 style="font-size:1.1rem;font-weight:700;margin:0">Yoga Class Prices (User Dashboard)</h2>
                <p class="text-muted" style="margin:2px 0 0;font-size:0.82rem">Modify any yoga type price below — changes reflect immediately in the user dashboard and checkout totals.</p>
            </div>
            <a href="/admin/yoga-types" class="btn btn-secondary btn-xs">Add / Edit / Delete Yoga Types →</a>
        </div>

        <?php if (empty($yogaTypes)): ?>
        <p class="text-muted">No yoga types found.</p>
        <?php else: ?>
        <div class="dashboard-table-container">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Yoga Type</th>
                        <th>Duration &amp; Level</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th>Currency</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($yogaTypes as $yt): ?>
                    <tr data-kind="yoga_type" data-id="<?= (int) $yt['id'] ?>">
                        <td style="font-weight:600"><?= View::e($yt['name']) ?></td>
                        <td class="text-muted" style="font-size:0.85rem"><?= (int) ($yt['duration_minutes'] ?? 60) ?> min · <?= View::e($yt['level'] ?: 'All Levels') ?></td>
                        <td>
                            <span class="badge <?= (int) $yt['is_active'] ? 'badge-confirmed' : 'badge-cancelled' ?>"><?= (int) $yt['is_active'] ? 'Active' : 'Inactive' ?></span>
                        </td>
                        <td style="width:140px">
                            <input type="number" class="form-group__control js-price-input" min="0" step="0.01" value="<?= number_format((float) $yt['price'], 2, '.', '') ?>" style="padding:6px 10px">
                        </td>
                        <td style="width:95px">
                            <input type="text" class="form-group__control js-currency-input" maxlength="3" value="<?= View::e($yt['currency'] ?? 'INR') ?>" style="padding:6px 10px;text-transform:uppercase">
                        </td>
                        <td style="text-align:right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" class="btn btn-primary btn-xs js-save-price-btn">Save Price</button>
                                <button type="button" class="btn btn-ghost btn-xs text-error js-delete-yoga-row" data-id="<?= (int) $yt['id'] ?>" data-name="<?= View::e($yt['name']) ?>" title="Delete yoga type">
                                    <?= View::icon('trash', 'icon', 14) ?>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- Section 3: Quick Price Modification for Session Packages -->
    <div class="card" style="padding:20px 24px">
        <div class="flex items-center justify-between flex-wrap gap-2 mb-4">
            <div>
                <h2 style="font-size:1.1rem;font-weight:700;margin:0">Session Package Prices</h2>
                <p class="text-muted" style="margin:2px 0 0;font-size:0.82rem">Modify base package prices directly or manage full package details.</p>
            </div>
            <a href="/admin/packages" class="btn btn-secondary btn-xs">Add / Edit / Delete Packages →</a>
        </div>

        <?php if (empty($packages)): ?>
        <p class="text-muted">No packages found.</p>
        <?php else: ?>
        <div class="dashboard-table-container">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Package</th>
                        <th>Sessions &amp; Duration</th>
                        <th>Status</th>
                        <th>Base Price</th>
                        <th>Currency</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($packages as $pkg): ?>
                    <tr data-kind="package" data-id="<?= (int) $pkg['id'] ?>">
                        <td style="font-weight:600"><?= View::e($pkg['name']) ?></td>
                        <td class="text-muted" style="font-size:0.85rem"><?= (int) $pkg['sessions_count'] ?> session(s) · <?= (int) $pkg['duration_minutes'] ?> min</td>
                        <td>
                            <span class="badge <?= (int) $pkg['is_active'] ? 'badge-confirmed' : 'badge-cancelled' ?>"><?= (int) $pkg['is_active'] ? 'Active' : 'Inactive' ?></span>
                        </td>
                        <td style="width:140px">
                            <input type="number" class="form-group__control js-price-input" min="0" step="0.01" value="<?= number_format((float) $pkg['price'], 2, '.', '') ?>" style="padding:6px 10px">
                        </td>
                        <td style="width:95px">
                            <input type="text" class="form-group__control js-currency-input" maxlength="3" value="<?= View::e($pkg['currency'] ?? 'INR') ?>" style="padding:6px 10px;text-transform:uppercase">
                        </td>
                        <td style="text-align:right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" class="btn btn-primary btn-xs js-save-price-btn">Save Price</button>
                                <button type="button" class="btn btn-ghost btn-xs text-error js-delete-pkg-row" data-id="<?= (int) $pkg['id'] ?>" data-name="<?= View::e($pkg['name']) ?>" title="Delete package">
                                    <?= View::icon('trash', 'icon', 14) ?>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add / Edit Tax Modal -->
<div class="modal-overlay" id="tax-modal-overlay" style="display:none">
    <div class="modal modal-glass">
        <div class="modal__header">
            <div class="modal__title" id="tax-modal-title">Add Tax Rule</div>
            <button type="button" class="modal__close" id="tax-modal-close" aria-label="Close">&times;</button>
        </div>
        <form id="tax-form">
            <input type="hidden" name="id" value="">
            <div class="modal__body flex flex-col gap-4">
                <div class="form-group">
                    <input type="text" name="name" class="form-group__control" placeholder=" " required maxlength="100">
                    <label class="form-group__label">Tax Name (e.g. GST, Platform Tax, CGST)</label>
                </div>
                <div class="flex gap-3 flex-wrap">
                    <div class="form-group" style="flex:1;min-width:140px">
                        <select name="tax_type" class="form-group__control" required>
                            <option value="percent">Percentage (%)</option>
                            <option value="flat">Flat Amount</option>
                        </select>
                        <label class="form-group__label">Tax Type</label>
                    </div>
                    <div class="form-group" style="flex:1;min-width:140px">
                        <input type="number" name="rate" class="form-group__control" placeholder=" " required min="0" step="0.01" value="5">
                        <label class="form-group__label">Rate / Amount</label>
                    </div>
                    <div class="form-group" style="width:100px">
                        <input type="number" name="sort_order" class="form-group__control" placeholder=" " min="0" value="0">
                        <label class="form-group__label">Order</label>
                    </div>
                </div>
                <div class="form-group">
                    <input type="text" name="description" class="form-group__control" placeholder=" " maxlength="255">
                    <label class="form-group__label">Description (optional)</label>
                </div>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_active" checked> Active</label>
                <div class="form-group__error" id="tax-form-error"></div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn-ghost" id="tax-modal-cancel">Cancel</button>
                <button type="submit" class="btn btn-primary" id="tax-submit-btn">Save Tax</button>
            </div>
        </form>
    </div>
</div>

<script type="module">
import { apiPost, apiPut } from '/assets/js/modules/api.js';
import toast from '/assets/js/modules/toast.js';

const overlay = document.getElementById('tax-modal-overlay');
const form = document.getElementById('tax-form');
const title = document.getElementById('tax-modal-title');
const submitBtn = document.getElementById('tax-submit-btn');
const errorBox = document.getElementById('tax-form-error');

function openTaxModal(tax) {
    form.reset();
    errorBox.textContent = '';
    if (tax) {
        title.textContent = 'Edit Tax Rule';
        form.id.value = tax.id;
        form.name.value = tax.name || '';
        form.tax_type.value = tax.tax_type || 'percent';
        form.rate.value = tax.rate ?? 0;
        form.sort_order.value = tax.sort_order ?? 0;
        form.description.value = tax.description || '';
        form.is_active.checked = !!Number(tax.is_active);
    } else {
        title.textContent = 'Add Tax Rule';
        form.id.value = '';
        form.is_active.checked = true;
    }
    overlay.style.display = 'flex';
}

function closeTaxModal() {
    overlay.style.display = 'none';
}

document.getElementById('add-tax-btn').addEventListener('click', () => openTaxModal(null));
document.getElementById('tax-modal-close').addEventListener('click', closeTaxModal);
document.getElementById('tax-modal-cancel').addEventListener('click', closeTaxModal);
overlay.addEventListener('click', (e) => { if (e.target === overlay) closeTaxModal(); });

document.querySelectorAll('.edit-tax-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const tax = JSON.parse(btn.closest('[data-tax]').dataset.tax);
        openTaxModal(tax);
    });
});

document.querySelectorAll('.toggle-tax-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
        btn.classList.add('is-loading');
        btn.disabled = true;
        try {
            await apiPost(`/admin/taxes/${btn.dataset.id}/toggle-active`, {});
            window.location.reload();
        } catch (err) {
            toast.error(err.message);
            btn.classList.remove('is-loading');
            btn.disabled = false;
        }
    });
});

document.querySelectorAll('.delete-tax-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const name = btn.dataset.name || 'this tax rule';
        if (!window.confirm(`Delete "${name}" permanently?`)) return;
        btn.classList.add('is-loading');
        btn.disabled = true;
        try {
            const res = await apiPost(`/admin/taxes/${btn.dataset.id}/delete`, {});
            toast.success(res?.message ?? 'Tax deleted.');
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

    const payload = {
        name: form.name.value.trim(),
        tax_type: form.tax_type.value,
        rate: Number(form.rate.value),
        sort_order: Number(form.sort_order.value || 0),
        description: form.description.value.trim(),
        is_active: form.is_active.checked,
    };

    try {
        if (form.id.value) {
            await apiPut(`/admin/taxes/${form.id.value}`, payload);
        } else {
            await apiPost('/admin/taxes', payload);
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

document.querySelectorAll('.js-save-price-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const row = btn.closest('tr');
        const kind = row.dataset.kind;
        const id = Number(row.dataset.id);
        const price = Number(row.querySelector('.js-price-input').value);
        const currency = row.querySelector('.js-currency-input').value.trim().toUpperCase();

        btn.classList.add('is-loading');
        btn.disabled = true;
        try {
            const res = await apiPost('/admin/taxes/update-prices', { kind, id, price, currency });
            toast.success(res?.message ?? 'Price saved.');
        } catch (err) {
            toast.error(err.message);
        } finally {
            btn.classList.remove('is-loading');
            btn.disabled = false;
        }
    });
});

document.querySelectorAll('.js-delete-yoga-row').forEach((btn) => {
    btn.addEventListener('click', async () => {
        if (!window.confirm(`Delete "${btn.dataset.name}" permanently?`)) return;
        try {
            const res = await apiPost(`/admin/yoga-types/${btn.dataset.id}/delete`, {});
            toast.success(res?.message ?? 'Deleted.');
            window.location.reload();
        } catch (err) {
            toast.error(err.message);
        }
    });
});

document.querySelectorAll('.js-delete-pkg-row').forEach((btn) => {
    btn.addEventListener('click', async () => {
        if (!window.confirm(`Delete "${btn.dataset.name}" permanently?`)) return;
        try {
            const res = await apiPost(`/admin/packages/${btn.dataset.id}/delete`, {});
            toast.success(res?.message ?? 'Deleted.');
            window.location.reload();
        } catch (err) {
            toast.error(err.message);
        }
    });
});
</script>
