<?php

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\YogaType;

final class YogaTypeController extends Controller
{
    private const MAX_IMAGE_BYTES = 4 * 1024 * 1024;
    private const ALLOWED_IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public function index(Request $request): void
    {
        $yogaTypes = YogaType::allOrdered();
        $defaultCurrency = strtoupper((string) Setting::get('default_currency', 'INR'));

        $this->view('admin/yoga-types', [
            'yogaTypes' => $yogaTypes,
            'defaultCurrency' => $defaultCurrency,
            'presetImages' => $this->presetImages(),
        ], 'dashboard');
    }

    public function store(Request $request): void
    {
        $this->validatePayload($request);

        $name = trim((string) $request->input('name'));
        $imagePath = trim((string) $request->input('image_path', ''));
        $uploadedPath = $this->handleImageUpload();
        if ($uploadedPath !== null) {
            $imagePath = $uploadedPath;
        }

        $id = YogaType::insert([
            'slug' => YogaType::uniqueSlug($name),
            'name' => $name,
            'tagline' => $this->nullableString($request->input('tagline')),
            'description' => $this->nullableString($request->input('description')),
            'details' => $this->nullableString($request->input('details')),
            'duration_minutes' => max(15, (int) $request->input('duration_minutes', 60)),
            'level' => trim((string) $request->input('level', 'All Levels')) ?: 'All Levels',
            'session_format' => trim((string) $request->input('session_format', 'Live 1:1 / Group')) ?: 'Live 1:1 / Group',
            'price' => round((float) $request->input('price'), 2),
            'currency' => strtoupper(trim((string) $request->input('currency', 'INR')) ?: 'INR'),
            'image_path' => $imagePath !== '' ? $imagePath : '/assets/img/client/pose-side-stretch.webp',
            'image_position' => trim((string) $request->input('image_position', 'center 25%')) ?: 'center 25%',
            'is_active' => $this->toBoolInt($request->input('is_active', true)),
            'sort_order' => max(0, (int) $request->input('sort_order', 0)),
        ]);

        ActivityLog::log(Auth::id(), 'yoga_type_created', 'yoga_type', $id, ['name' => $name]);

        $this->success(['id' => $id], 'Yoga type added.');
    }

    public function update(Request $request, int $id): void
    {
        $existing = YogaType::find($id);
        if (!$existing) {
            $this->fail('Yoga type not found.', 404);
        }

        $this->validatePayload($request);

        $name = trim((string) $request->input('name'));
        $imagePath = trim((string) $request->input('image_path', (string) ($existing['image_path'] ?? '')));
        $uploadedPath = $this->handleImageUpload();
        if ($uploadedPath !== null) {
            $imagePath = $uploadedPath;
        }

        YogaType::update($id, [
            'slug' => YogaType::uniqueSlug($name, $id),
            'name' => $name,
            'tagline' => $this->nullableString($request->input('tagline')),
            'description' => $this->nullableString($request->input('description')),
            'details' => $this->nullableString($request->input('details')),
            'duration_minutes' => max(15, (int) $request->input('duration_minutes', 60)),
            'level' => trim((string) $request->input('level', 'All Levels')) ?: 'All Levels',
            'session_format' => trim((string) $request->input('session_format', 'Live 1:1 / Group')) ?: 'Live 1:1 / Group',
            'price' => round((float) $request->input('price'), 2),
            'currency' => strtoupper(trim((string) $request->input('currency', 'INR')) ?: 'INR'),
            'image_path' => $imagePath !== '' ? $imagePath : null,
            'image_position' => trim((string) $request->input('image_position', 'center 25%')) ?: 'center 25%',
            'is_active' => $this->toBoolInt($request->input('is_active', true)),
            'sort_order' => max(0, (int) $request->input('sort_order', 0)),
        ]);

        ActivityLog::log(Auth::id(), 'yoga_type_updated', 'yoga_type', $id, ['name' => $name]);

        $this->success(null, 'Yoga type updated.');
    }

    public function toggleActive(Request $request, int $id): void
    {
        $yogaType = YogaType::find($id);
        if (!$yogaType) {
            $this->fail('Yoga type not found.', 404);
        }

        $newState = (int) $yogaType['is_active'] ? 0 : 1;
        YogaType::update($id, ['is_active' => $newState]);
        ActivityLog::log(Auth::id(), $newState ? 'yoga_type_activated' : 'yoga_type_deactivated', 'yoga_type', $id);

        $this->success(['is_active' => $newState], $newState ? 'Yoga type activated.' : 'Yoga type deactivated.');
    }

    public function delete(Request $request, int $id): void
    {
        $yogaType = YogaType::find($id);
        if (!$yogaType) {
            $this->fail('Yoga type not found.', 404);
        }

        $name = (string) $yogaType['name'];
        $db = Database::connection();
        $db->prepare('UPDATE bookings SET yoga_type_id = NULL WHERE yoga_type_id = :id')->execute(['id' => $id]);
        YogaType::delete($id);

        ActivityLog::log(Auth::id(), 'yoga_type_deleted', 'yoga_type', $id, ['name' => $name]);

        $this->success(null, sprintf('"%s" has been deleted.', $name));
    }

    private function validatePayload(Request $request): void
    {
        $validator = $this->validate($request, [
            'name' => 'required|min:2|max:150',
            'price' => 'required|numeric',
            'duration_minutes' => 'required|integer',
            'currency' => 'required|max:3',
        ]);
        if ($validator->fails()) {
            $this->fail($validator->firstError() ?? 'Validation failed.', 422, $validator->errors());
        }
        if ((float) $request->input('price') < 0) {
            $this->fail('Price must be 0 or greater.', 422, ['price' => ['Price must be 0 or greater.']]);
        }
        if ((int) $request->input('duration_minutes') < 15) {
            $this->fail('Duration must be at least 15 minutes.', 422, ['duration_minutes' => ['Duration must be at least 15 minutes.']]);
        }
    }

    private function nullableString(mixed $val): ?string
    {
        $s = trim((string) ($val ?? ''));
        return $s !== '' ? $s : null;
    }

    private function toBoolInt(mixed $val): int
    {
        if (is_bool($val)) {
            return $val ? 1 : 0;
        }
        return filter_var($val, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
    }

    private function handleImageUpload(): ?string
    {
        if (empty($_FILES['image']) || ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES['image'];
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $this->fail('Image upload failed. Please try again.', 422);
        }

        $mime = mime_content_type($file['tmp_name']);
        if (!isset(self::ALLOWED_IMAGE_MIMES[$mime])) {
            $this->fail('Please upload a JPG, PNG, or WEBP image.', 422);
        }

        if ($file['size'] > self::MAX_IMAGE_BYTES) {
            $this->fail('Image must be smaller than 4MB.', 422);
        }

        $dir = dirname(__DIR__, 3) . '/public/assets/img/programs';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'yoga-' . time() . '-' . random_int(100, 999) . '.' . self::ALLOWED_IMAGE_MIMES[$mime];
        $destination = $dir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $this->fail('Could not save uploaded image.', 500);
        }

        return '/assets/img/programs/' . $filename;
    }

    private function presetImages(): array
    {
        return [
            '/assets/img/client/pose-side-stretch.webp' => 'Regular Yoga',
            '/assets/img/client/about-journey.webp' => "Women's Wellness",
            '/assets/img/client/pose-boat-balcony.webp' => 'Mat Pilates',
            '/assets/img/client/philosophy-meditation.webp' => 'Private Session / Meditation',
            '/assets/img/programs/face-yoga.webp' => 'Face Yoga',
            '/assets/img/programs/prenatal-yoga.webp' => 'Prenatal Yoga',
            '/assets/img/programs/preconception-yoga.webp' => 'Preconception Yoga',
            '/assets/img/programs/kids-yoga.webp' => 'Kids Yoga',
            '/assets/img/programs/postnatal-yoga.webp' => 'Postnatal Yoga',
            '/assets/img/programs/yoga-therapy.webp' => 'Yoga Therapy',
        ];
    }
}
