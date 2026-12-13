<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Pricing;
use App\Core\Request;
use App\Models\Favorite;
use App\Models\Instructor;
use App\Models\InstructorAvailability;
use App\Models\InstructorReview;
use App\Models\InstructorService;
use App\Models\Package;
use App\Models\ServiceType;
use App\Models\YogaType;

final class InstructorController extends Controller
{
    public function index(Request $request): void
    {
        $packageId = $request->query('package');
        $serviceTypeId = $request->query('service');
        $yogaTypeParam = trim((string) $request->query('yoga_type', ''));
        $selectedProgram = trim((string) $request->query('program', ''));
        $selectedYogaType = YogaType::resolveFromRequest($yogaTypeParam, $selectedProgram);
        if ($selectedYogaType && $selectedProgram === '') {
            $selectedProgram = (string) $selectedYogaType['name'];
        }

        $filters = [];
        if ($packageId) {
            $filters['package_id'] = (int) $packageId;
        }
        if ($serviceTypeId) {
            $filters['service_type_id'] = (int) $serviceTypeId;
        }

        $instructors = Instructor::searchActive($filters);

        $calcPackageId = $packageId;
        if (!$calcPackageId && $serviceTypeId) {
            $pkg = Package::forServiceType((int) $serviceTypeId)[0] ?? null;
            $calcPackageId = $pkg['id'] ?? null;
        }

        if ($calcPackageId) {
            foreach ($instructors as &$instructor) {
                $baseEff = InstructorService::effectivePrice($instructor['id'], (int) $calcPackageId);
                $instructor['effective_price'] = $baseEff !== null
                    ? Pricing::adjustedPackagePrice($baseEff, $selectedYogaType)
                    : null;
            }
            unset($instructor);
        }

        $activePackages = Package::activeAll();
        $user = Auth::user();
        $isClient = $user && ($user['role'] ?? '') === 'client';
        $layout = $isClient ? 'dashboard' : 'main';
        $instructorsBase = $isClient ? '/dashboard/instructors' : '/instructors';
        $bookBase = $isClient ? '/dashboard/book' : '/services';

        $this->view('instructors/index', [
            'instructors' => $instructors,
            'serviceTypes' => ServiceType::activeOrdered(),
            'selectedPackageId' => $packageId,
            'selectedServiceTypeId' => $serviceTypeId,
            'selectedYogaType' => $selectedYogaType,
            'selectedProgram' => $selectedProgram,
            'defaultPackageId' => $activePackages[0]['id'] ?? null,
            'instructorsBase' => $instructorsBase,
            'bookBase' => $bookBase,
        ], $layout);
    }

    public function show(Request $request, string $id): void
    {
        $instructor = Instructor::findWithName((int) $id);
        $user = Auth::user();

        if (!$instructor || $instructor['status'] !== 'active') {
            $this->redirect($user && ($user['role'] ?? '') === 'client' ? '/dashboard/instructors' : '/instructors');
        }

        $layout = ($user && ($user['role'] ?? '') === 'client') ? 'dashboard' : 'main';
        $yogaTypeParam = trim((string) $request->query('yoga_type', ''));
        $selectedProgram = trim((string) $request->query('program', ''));
        $selectedYogaType = YogaType::resolveFromRequest($yogaTypeParam, $selectedProgram);
        if ($selectedYogaType && $selectedProgram === '') {
            $selectedProgram = (string) $selectedYogaType['name'];
        }

        $this->view('instructors/show', [
            'instructor' => $instructor,
            'reviews' => InstructorReview::forInstructor($instructor['id']),
            'availability' => InstructorAvailability::forInstructor($instructor['id']),
            'packageId' => $request->query('package'),
            'selectedYogaType' => $selectedYogaType,
            'baseReferencePrice' => Pricing::baseReferencePrice(),
            'selectedProgram' => $selectedProgram,
            'isFavorited' => Favorite::isFavorited(Auth::id(), (int) $instructor['id']),
        ], $layout);
    }
}
