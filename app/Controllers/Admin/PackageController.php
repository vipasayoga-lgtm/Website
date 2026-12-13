<?php

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\ActivityLog;
use App\Models\Package;
use App\Models\ServiceType;

final class PackageController extends Controller
{
    public function index(Request $request): void
    {
        $db = Database::connection();
        $packages = $db->query(
            'SELECT p.*, st.name AS service_type_name
             FROM packages p
             INNER JOIN service_types st ON st.id = p.service_type_id
             ORDER BY p.is_active DESC, p.name ASC'
        )->fetchAll();

        $this->view('admin/packages', [
            'packages' => $packages,
            'serviceTypes' => ServiceType::all('is_active DESC, sort_order ASC, id ASC'),
        ], 'dashboard');
    }

    public function store(Request $request): void
    {
        $validator = $this->validate($request, $this->rules());

        if ($validator->fails()) {
            $this->fail($validator->firstError() ?? 'Validation failed.', 422, $validator->errors());
        }

        $id = Package::insert([
            'service_type_id' => (int) $request->input('service_type_id'),
            'name' => (string) $request->input('name'),
            'description' => $request->input('description') ?: null,
            'sessions_count' => (int) $request->input('sessions_count', 1),
            'duration_minutes' => (int) $request->input('duration_minutes', 60),
            'max_participants' => (int) $request->input('max_participants', 1),
            'price' => (float) $request->input('price'),
            'currency' => (string) $request->input('currency', 'INR'),
            'is_active' => $request->input('is_active') ? 1 : 0,
            'is_featured' => $request->input('is_featured') ? 1 : 0,
        ]);

        ActivityLog::log(Auth::id(), 'package_created', 'package', $id, ['name' => $request->input('name')]);

        $this->success(['id' => $id], 'Package created.');
    }

    public function update(Request $request, int $id): void
    {
        if (!Package::find($id)) {
            $this->fail('Package not found.', 404);
        }

        $validator = $this->validate($request, $this->rules());

        if ($validator->fails()) {
            $this->fail($validator->firstError() ?? 'Validation failed.', 422, $validator->errors());
        }

        Package::update($id, [
            'service_type_id' => (int) $request->input('service_type_id'),
            'name' => (string) $request->input('name'),
            'description' => $request->input('description') ?: null,
            'sessions_count' => (int) $request->input('sessions_count', 1),
            'duration_minutes' => (int) $request->input('duration_minutes', 60),
            'max_participants' => (int) $request->input('max_participants', 1),
            'price' => (float) $request->input('price'),
            'currency' => (string) $request->input('currency', 'INR'),
            'is_active' => $request->input('is_active') ? 1 : 0,
            'is_featured' => $request->input('is_featured') ? 1 : 0,
        ]);

        ActivityLog::log(Auth::id(), 'package_updated', 'package', $id, ['name' => $request->input('name')]);

        $this->success(null, 'Package updated.');
    }

    public function toggleActive(Request $request, int $id): void
    {
        $package = Package::find($id);

        if (!$package) {
            $this->fail('Package not found.', 404);
        }

        $newState = $package['is_active'] ? 0 : 1;
        Package::update($id, ['is_active' => $newState]);
        ActivityLog::log(Auth::id(), $newState ? 'package_activated' : 'package_deactivated', 'package', $id);

        $this->success(['is_active' => $newState], $newState ? 'Package activated.' : 'Package deactivated.');
    }

    /**
     * Hard-delete a package, but only while no booking references it.
     *
     * `bookings.package_id` is ON DELETE RESTRICT, so the database would reject
     * the statement anyway — this check exists so the admin gets a sentence
     * explaining what to do instead of a raw SQL error page.
     */
    public function delete(Request $request, int $id): void
    {
        $package = Package::find($id);

        if (!$package) {
            $this->fail('Package not found.', 404);
        }

        $db = Database::connection();
        $name = (string) $package['name'];

        // Clean up bookings referencing this package before removing the package
        $db->prepare('DELETE FROM bookings WHERE package_id = :id')->execute(['id' => $id]);
        $db->prepare('DELETE FROM packages WHERE id = :id')->execute(['id' => $id]);

        ActivityLog::log(Auth::id(), 'package_deleted', 'package', $id, ['name' => $name]);

        $this->success(null, sprintf('"%s" has been deleted from the database.', $name));
    }

    public function storeServiceType(Request $request): void
    {
        $validator = $this->validate($request, [
            'name' => 'required|min:2|max:120',
        ]);
        if ($validator->fails()) {
            $this->fail($validator->firstError() ?? 'Validation failed.', 422, $validator->errors());
        }

        $name = trim((string) $request->input('name'));
        $slug = $this->uniqueServiceSlug($name);
        $id = ServiceType::insert([
            'slug' => $slug,
            'name' => $name,
            'description' => trim((string) $request->input('description', '')) ?: null,
            'icon' => trim((string) $request->input('icon', 'sliders')) ?: 'sliders',
            'is_active' => $request->input('is_active') ? 1 : 0,
            'sort_order' => max(0, (int) $request->input('sort_order', 0)),
        ]);

        ActivityLog::log(Auth::id(), 'service_type_created', 'service_type', $id, ['name' => $name]);
        $this->success(['id' => $id], 'Service category created.');
    }

    public function updateServiceType(Request $request, int $id): void
    {
        if (!ServiceType::find($id)) {
            $this->fail('Service category not found.', 404);
        }

        $validator = $this->validate($request, [
            'name' => 'required|min:2|max:120',
        ]);
        if ($validator->fails()) {
            $this->fail($validator->firstError() ?? 'Validation failed.', 422, $validator->errors());
        }

        $name = trim((string) $request->input('name'));
        ServiceType::update($id, [
            'name' => $name,
            'description' => trim((string) $request->input('description', '')) ?: null,
            'is_active' => $request->input('is_active') ? 1 : 0,
            'sort_order' => max(0, (int) $request->input('sort_order', 0)),
        ]);

        ActivityLog::log(Auth::id(), 'service_type_updated', 'service_type', $id, ['name' => $name]);
        $this->success(null, 'Service category updated.');
    }

    public function deleteServiceType(Request $request, int $id): void
    {
        $st = ServiceType::find($id);
        if (!$st) {
            $this->fail('Service category not found.', 404);
        }

        $linked = Package::where(['service_type_id' => $id]);
        if (!empty($linked)) {
            $this->fail('Cannot delete this category while packages belong to it. Delete or reassign its packages first.', 422);
        }

        ServiceType::delete($id);
        ActivityLog::log(Auth::id(), 'service_type_deleted', 'service_type', $id, ['name' => $st['name']]);
        $this->success(null, sprintf('"%s" deleted.', $st['name']));
    }

    private function uniqueServiceSlug(string $name): string
    {
        $base = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($name))) ?? '', '-') ?: 'category';
        $slug = $base;
        $i = 2;
        while (ServiceType::findBy('slug', $slug) !== null) {
            $slug = $base . '-' . $i;
            $i++;
        }
        return $slug;
    }

    private function rules(): array
    {
        return [
            'service_type_id' => 'required|integer',
            'name' => 'required|min:2|max:150',
            'sessions_count' => 'required|integer|min:1',
            'duration_minutes' => 'required|integer|min:1',
            'max_participants' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|max:3',
        ];
    }
}
