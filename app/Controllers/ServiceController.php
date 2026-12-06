<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Models\Package;
use App\Models\PageContent;

final class ServiceController extends Controller
{
    public function index(Request $request): void
    {
        $packages = Package::activeAll();
        $programs = PageContent::programs();
        $selectedProgram = trim((string) $request->query('program', ''));
        $user = Auth::user();

        if ($user && ($user['role'] ?? '') === 'client') {
            $this->view('services/index', [
                'programs' => $programs,
                'packages' => $packages,
                'selectedProgram' => $selectedProgram,
                'instructorsBase' => '/dashboard/instructors',
                'bookBase' => '/dashboard/book',
            ], 'dashboard');
            return;
        }

        $this->view('services/index', [
            'programs' => $programs,
            'packages' => $packages,
            'selectedProgram' => $selectedProgram,
            'bookBase' => '/services',
        ], 'main');
    }
}
