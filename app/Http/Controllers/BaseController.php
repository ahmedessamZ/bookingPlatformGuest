<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

abstract class BaseController extends Controller
{

    /**
     * @var string
     */
    protected string $viewPath = '';

    /**
     * name of module which appear on view
     * @var string
     */
    protected string $pageName = '';

    /**
     * @var string
     */
    protected string $routePath = '';


    function __construct()
    {
        view()->share([
            'pageName' => $this->pageName,
            'routePath' => $this->routePath,
            'viewPath' => $this->viewPath,
        ]);
    }

    /**
     * @param string $view
     * @param array $variable
     * @return Factory|View|Application
     */
    protected function view(string $view, array $variable = []): Factory|View|Application
    {
        return view($view, $variable);
    }

}
