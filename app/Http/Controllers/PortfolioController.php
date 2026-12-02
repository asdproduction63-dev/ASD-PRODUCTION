<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Support\ProjectCard;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /** GET /karya — galeri semua karya terbit, dikelompokkan per layanan (tidak dicampur). */
    public function index(): View
    {
        $services = Service::active()
            ->with(['projects' => fn ($q) => $q->published()->galleryOrder()])
            ->get();

        $groups = $services->map(fn (Service $service) => ServiceController::card($service) + [
            'projects' => $service->projects->map(fn (Project $p) => ProjectCard::from($p))->all(),
        ])->all();

        return view('portfolio.index', [
            'groups' => $groups,
            'total' => array_sum(array_map(fn ($g) => count($g['projects']), $groups)),
        ]);
    }
}
