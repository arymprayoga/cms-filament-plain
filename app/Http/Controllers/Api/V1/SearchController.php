<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\HowToGuideResource;
use App\Http\Resources\KolResource;
use App\Http\Resources\MilestoneResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\TutorialResource;
use App\Models\Article;
use App\Models\Category;
use App\Models\HowToGuide;
use App\Models\Kol;
use App\Models\Milestone;
use App\Models\Product;
use App\Models\Tutorial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = $request->query('q', '');

        if (empty($query)) {
            return response()->json([
                'query' => $query,
                'results' => [
                    'articles' => [],
                    'categories' => [],
                    'products' => [],
                    'kols' => [],
                    'milestones' => [],
                    'tutorials' => [],
                    'how_to_guides' => [],
                ],
            ]);
        }

        $domainSlug = request()->attributes->get('current_domain')?->slug;
        $queryHash = md5($query);
        $cacheKey = "api:v1:{$domainSlug}:search:q={$queryHash}";

        return $this->rememberWithTags($cacheKey, ["api:v1:{$domainSlug}:search"], 60, function () use ($query) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $query);
            $like = "%{$escaped}%";

            $domainSlug = request()->attributes->get('current_domain')?->slug;

            $articles = Article::where('status', 'published')
                ->where('domain_slug', $domainSlug)
                ->where(function ($q) use ($like) {
                    $q->where('title', 'LIKE', $like)
                        ->orWhere('subtitle', 'LIKE', $like)
                        ->orWhere('slug', 'LIKE', $like);
                })
                ->limit(10)
                ->get();

            $categories = Category::where('domain_slug', $domainSlug)
                ->where(function ($q) use ($like) {
                    $q->where('name', 'LIKE', $like)
                        ->orWhere('description', 'LIKE', $like);
                })
                ->limit(10)
                ->get();

            $products = Product::where('domain_slug', $domainSlug)
                ->where(function ($q) use ($like) {
                    $q->where('title', 'LIKE', $like)
                        ->orWhere('description', 'LIKE', $like);
                })
                ->limit(10)
                ->get();

            $kols = Kol::where('is_active', true)
                ->where('domain_slug', $domainSlug)
                ->where(function ($q) use ($like) {
                    $q->where('judul', 'LIKE', $like)
                        ->orWhere('caption', 'LIKE', $like);
                })
                ->limit(10)
                ->get();

            $milestones = Milestone::where('domain_slug', $domainSlug)
                ->where(function ($q) use ($like) {
                    $q->where('title', 'LIKE', $like)
                        ->orWhere('description', 'LIKE', $like);
                })
                ->limit(10)
                ->get();

            $tutorials = Tutorial::where('is_active', true)
                ->where('domain_slug', $domainSlug)
                ->where(function ($q) use ($like) {
                    $q->where('title', 'LIKE', $like)
                        ->orWhere('description', 'LIKE', $like);
                })
                ->limit(10)
                ->get();

            $howToGuides = HowToGuide::where('status', 'published')
                ->where('domain_slug', $domainSlug)
                ->where(function ($q) use ($like) {
                    $q->where('title', 'LIKE', $like)
                        ->orWhere('subtitle', 'LIKE', $like)
                        ->orWhere('slug', 'LIKE', $like);
                })
                ->limit(10)
                ->get();

            return response()->json([
                'query' => $query,
                'results' => [
                    'articles' => ArticleResource::collection($articles),
                    'categories' => CategoryResource::collection($categories),
                    'products' => ProductResource::collection($products),
                    'kols' => KolResource::collection($kols),
                    'milestones' => MilestoneResource::collection($milestones),
                    'tutorials' => TutorialResource::collection($tutorials),
                    'how_to_guides' => HowToGuideResource::collection($howToGuides),
                ],
            ]);
        });
    }
}
