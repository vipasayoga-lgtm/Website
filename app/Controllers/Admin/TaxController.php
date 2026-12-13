<?php

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Models\ActivityLog;
use App\Models\Package;
use App\Models\Setting;
use App\Models\Tax;
use App\Models\YogaType;

final class TaxController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('admin/taxes', [
            'taxes' => Tax::allOrdered(),
            'yogaTypes' => YogaType::allOrdered(),
            'packages' => Package::all('is_active DESC, name ASC'),
            'defaultCurrency' => strtoupper((string) Setting::get('default_currency', 'INR')),
        ], 'dashboard');
    }

    public function store(Request $request): void
    {
        $validator = $this->validate($request, $this->rules());
        if ($validator->fails()) {
            $this->fail($validator->firstError() ?? 'Validation failed.', 422, $validator->errors());
        }

        $taxType = (string) $request->input('tax_type', 'percent');
        if (!in_array($taxType, ['percent', 'flat'], true)) {
            $this->fail('Tax type must be percent or flat.', 422);
        }

        $name = trim((string) $request->input('name'));
        $id = Tax::insert([
            'name' => $name,
            'tax_type' => $taxType,
            'rate' => round((float) $request->input('rate'), 2),
            'description' => trim((string) $request->input('description', '')) ?: null,
            'is_active' => $request->input('is_active') ? 1 : 0,
            'sort_order' => max(0, (int) $request->input('sort_order', 0)),
        ]);

        Tax::syncLegacySetting();
        ActivityLog::log(Auth::id(), 'tax_created', 'tax', $id, ['name' => $name]);

        $this->success(['id' => $id], 'Tax rule created.');
    }

    public function update(Request $request, int $id): void
    {
        if (!Tax::find($id)) {
            $this->fail('Tax rule not found.', 404);
        }

        $validator = $this->validate($request, $this->rules());
        if ($validator->fails()) {
            $this->fail($validator->firstError() ?? 'Validation failed.', 422, $validator->errors());
        }

        $taxType = (string) $request->input('tax_type', 'percent');
        if (!in_array($taxType, ['percent', 'flat'], true)) {
            $this->fail('Tax type must be percent or flat.', 422);
        }

        $name = trim((string) $request->input('name'));
        Tax::update($id, [
            'name' => $name,
            'tax_type' => $taxType,
            'rate' => round((float) $request->input('rate'), 2),
            'description' => trim((string) $request->input('description', '')) ?: null,
            'is_active' => $request->input('is_active') ? 1 : 0,
            'sort_order' => max(0, (int) $request->input('sort_order', 0)),
        ]);

        Tax::syncLegacySetting();
        ActivityLog::log(Auth::id(), 'tax_updated', 'tax', $id, ['name' => $name]);

        $this->success(null, 'Tax rule updated.');
    }

    public function toggleActive(Request $request, int $id): void
    {
        $tax = Tax::find($id);
        if (!$tax) {
            $this->fail('Tax rule not found.', 404);
        }

        $newState = (int) $tax['is_active'] ? 0 : 1;
        Tax::update($id, ['is_active' => $newState]);
        Tax::syncLegacySetting();
        ActivityLog::log(Auth::id(), $newState ? 'tax_activated' : 'tax_deactivated', 'tax', $id);

        $this->success(['is_active' => $newState], $newState ? 'Tax activated.' : 'Tax deactivated.');
    }

    public function delete(Request $request, int $id): void
    {
        $tax = Tax::find($id);
        if (!$tax) {
            $this->fail('Tax rule not found.', 404);
        }

        $name = (string) $tax['name'];
        Tax::delete($id);
        Tax::syncLegacySetting();
        ActivityLog::log(Auth::id(), 'tax_deleted', 'tax', $id, ['name' => $name]);

        $this->success(null, sprintf('"%s" has been deleted.', $name));
    }

    public function updatePrices(Request $request): void
    {
        $kind = (string) $request->input('kind', '');
        $id = (int) $request->input('id', 0);
        $price = (float) $request->input('price', -1);
        $currency = strtoupper(trim((string) $request->input('currency', 'INR')) ?: 'INR');

        if ($id <= 0 || $price < 0 || strlen($currency) > 3) {
            $this->fail('Please enter a valid non-negative price and 3-letter currency.', 422);
        }

        if ($kind === 'yoga_type') {
            $item = YogaType::find($id);
            if (!$item) {
                $this->fail('Yoga type not found.', 404);
            }
            YogaType::update($id, ['price' => round($price, 2), 'currency' => $currency]);
            ActivityLog::log(Auth::id(), 'yoga_type_price_updated', 'yoga_type', $id, ['price' => $price, 'currency' => $currency]);
            $this->success(null, 'Yoga class price updated.');
        }

        if ($kind === 'package') {
            $item = Package::find($id);
            if (!$item) {
                $this->fail('Package not found.', 404);
            }
            Package::update($id, ['price' => round($price, 2), 'currency' => $currency]);
            ActivityLog::log(Auth::id(), 'package_price_updated', 'package', $id, ['price' => $price, 'currency' => $currency]);
            $this->success(null, 'Package price updated.');
        }

        $this->fail('Invalid price item type.', 422);
    }

    private function rules(): array
    {
        return [
            'name' => 'required|min:2|max:100',
            'tax_type' => 'required',
            'rate' => 'required|numeric|min:0',
        ];
    }
}
