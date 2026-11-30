<?php

namespace App\Http\Controllers;

use App\Support\NusantaraContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'businessLines' => NusantaraContent::businessLines(),
            'products' => NusantaraContent::products(),
            'certifications' => NusantaraContent::certifications(),
            'channels' => NusantaraContent::channels(),
            'recipes' => NusantaraContent::recipes(),
            'articles' => NusantaraContent::articles(),
            'comproChapters' => NusantaraContent::comproChapters(),
            'comproVideoUrl' => NusantaraContent::comproVideoUrl(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'facilities' => NusantaraContent::facilities(),
        ]);
    }

    public function businessLineIndex(): View
    {
        return view('pages.business-line.index', [
            'businessLines' => NusantaraContent::businessLines(),
        ]);
    }

    public function businessLineShow(string $slug): View
    {
        $unit = NusantaraContent::findBusinessLine($slug);

        if ($unit === null) {
            abort(404);
        }

        $relatedSlugs = $unit['related_products'] ?? [];
        $unitProducts = array_values(array_filter(
            NusantaraContent::products(),
            fn (array $product): bool => in_array($product['slug'], $relatedSlugs, true)
        ));

        $otherUnits = array_values(array_filter(
            NusantaraContent::businessLines(),
            fn (array $item): bool => $item['slug'] !== $unit['slug']
        ));

        return view('pages.business-line.show', [
            'unit' => $unit,
            'unitProducts' => $unitProducts,
            'otherUnits' => $otherUnits,
        ]);
    }

    public function productsIndex(Request $request): View
    {
        $allowedCategories = ['all', 'frozen-tuna', 'canned-tuna', 'tilapia', 'crabmeat', 'food-service', 'seafood-trading'];
        $activeCategory = (string) $request->query('category', 'all');

        if (! in_array($activeCategory, $allowedCategories, true)) {
            $activeCategory = 'all';
        }

        return view('pages.products.index', [
            'activeCategory' => $activeCategory,
            'products' => NusantaraContent::products($activeCategory),
        ]);
    }

    public function productsShow(string $slug): View
    {
        $product = NusantaraContent::findProduct($slug);

        if ($product === null) {
            abort(404);
        }

        return view('pages.products.show', [
            'product' => $product,
        ]);
    }

    public function sustainability(): View
    {
        return view('pages.insight.sustainability', [
            'certifications' => NusantaraContent::certifications(),
        ]);
    }

    public function recipesIndex(): View
    {
        return view('pages.insight.recipes.index', [
            'recipes' => NusantaraContent::recipes(),
        ]);
    }

    public function recipesShow(string $slug): View
    {
        $recipe = NusantaraContent::findRecipe($slug);

        if ($recipe === null) {
            abort(404);
        }

        return view('pages.insight.recipes.show', [
            'recipe' => $recipe,
        ]);
    }

    public function articlesIndex(): View
    {
        return view('pages.insight.articles.index', [
            'articles' => NusantaraContent::articles(),
        ]);
    }

    public function articlesShow(string $slug): View
    {
        $article = NusantaraContent::findArticle($slug);

        if ($article === null) {
            abort(404);
        }

        return view('pages.insight.articles.show', [
            'article' => $article,
        ]);
    }

    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        if (! in_array($locale, ['en', 'id'], true)) {
            $locale = 'en';
        }

        $request->session()->put('locale', $locale);
        App::setLocale($locale);

        return redirect()->back(fallback: route('home'))
            ->with('toast', __('site.common.language_switched'));
    }
}
