<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Pricing;
use App\Core\Request;
use App\Models\Package;
use App\Models\PageContent;
use App\Models\ServiceType;
use App\Models\YogaType;

final class ServiceController extends Controller
{
    public function index(Request $request): void
    {
        $packages = Package::activeAll();
        $yogaTypes = YogaType::activeOrdered();
        $programs = PageContent::programs();
        $yogaTypeParam = trim((string) $request->query('yoga_type', ''));
        $selectedProgram = trim((string) $request->query('program', ''));
        $selectedYogaType = YogaType::resolveFromRequest($yogaTypeParam, $selectedProgram);
        if ($selectedYogaType && $selectedProgram === '') {
            $selectedProgram = (string) $selectedYogaType['name'];
        }
        $user = Auth::user();
        $role = $user['role'] ?? '';

        if ($user && $role === 'admin') {
            $this->view('services/index', [
                'isAdmin' => true,
                'yogaTypes' => YogaType::allOrdered(),
                'selectedYogaType' => $selectedYogaType,
                'baseReferencePrice' => Pricing::baseReferencePrice(),
                'programs' => $programs,
                'packages' => Package::all('is_active DESC, is_featured DESC, id ASC'),
                'serviceTypes' => ServiceType::all('is_active DESC, sort_order ASC, id ASC'),
                'selectedProgram' => $selectedProgram,
                'instructorsBase' => '/instructors',
                'bookBase' => '/services',
            ], 'dashboard');
            return;
        }

        if ($user && $role === 'client') {
            $this->view('services/index', [
                'yogaTypes' => $yogaTypes,
                'selectedYogaType' => $selectedYogaType,
                'baseReferencePrice' => Pricing::baseReferencePrice(),
                'programs' => $programs,
                'packages' => $packages,
                'selectedProgram' => $selectedProgram,
                'instructorsBase' => '/dashboard/instructors',
                'bookBase' => '/dashboard/book',
            ], 'dashboard');
            return;
        }

        $this->view('services/index', [
            'yogaTypes' => $yogaTypes,
            'selectedYogaType' => $selectedYogaType,
            'baseReferencePrice' => Pricing::baseReferencePrice(),
            'programs' => $programs,
            'packages' => $packages,
            'selectedProgram' => $selectedProgram,
            'bookBase' => '/services',
        ], 'main');
    }
}
