<?php

namespace App\Http\Controllers;

use App\Http\Resources\Website\Blog\BlogCollection;
use App\Http\Resources\Website\Blog\BlogResource;
use App\Services\Blog\BlogService;
use Illuminate\Contracts\View\View;

class BlogController extends BaseController
{
    protected string $viewPath = 'pages.blog';


    // constructor
    public function __construct(
        public BlogService $blogService,
    ) {
    }

    /**
     * Display a listing of blog articles.
     *
     * @return \Illuminate\Contracts\View\View
     * @throws \Exception When article transformation fails
     */
    public function index()
    {
        $articles = $this->blogService->list();
        $coverArticle = $this->blogService->getCover();
        $popularArticles = $this->blogService->getPopular();

        $articles = new BlogCollection($articles, true);
        $coverArticle = $coverArticle ? new BlogResource($coverArticle) : null;
        $popularArticles = $popularArticles ? new BlogCollection($popularArticles, false) : null;

        $articles = collectionToArray($articles);

        $coverArticle = collectionToArray($coverArticle);

        $popularArticles = collectionToArray($popularArticles);
        $popularArticles = $popularArticles['data']['articles'];
        $popularArticles = [
            'first' => $popularArticles[0] ?? null,
            'other' => array_slice($popularArticles, 1),
        ];

        return $this->view("{$this->viewPath}.index", [
            'articles' => $articles['data']['articles'] ?? [],
            'coverArticle' => $coverArticle['data'] ?? null,
            'popularArticles' => $popularArticles,
            'pagination' => $articles['data']['pagination'] ?? []
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return View
     */
    public function show($slug)
    {
        $article = $this->blogService->getBySlug($slug);

        $article = $article ? new BlogResource($article) : null;

        $article = collectionToArray($article);

        return $this->view("{$this->viewPath}.show", [
            'article' => $article['data']
        ]);

    }

    public function getLatestBlogs()
    {
        $articles = $this->blogService->getLatestTwoBlogsForHosts();
        $articles = new BlogCollection($articles, false);
        $articles = collectionToArray($articles);

        return response()->json([
            'status' => true,
            'data' => $articles['data']?? []
        ]);
    }
}
