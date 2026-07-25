<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Repositories\Admin\LandingPageRepository;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public $repository;

    public function __construct(LandingPageRepository $repository)
    {
        $this->authorizeResource(LandingPage::class, 'landingPage');
        $this->repository = $repository;
    }

    public function index()
    {
        return $this->repository->index();
    }

    public function update(Request $request, LandingPage $landingPage)
    {
        return $this->repository->update($request, $landingPage->id);
    }
}
