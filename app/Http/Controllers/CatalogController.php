<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public const SECTIONS = [
        'training-categories' => [
            'type' => Category::TYPE_TRAINING,
            'label' => 'Training Categories',
            'icon' => 'tags',
            'route' => 'unit-director.catalogs.training-categories',
            'title' => 'Training Categories',
            'subtitle' => 'Create, rename, and deactivate category values used in training dropdowns across Staff Training and Management System.',
            'card_title' => 'Category management',
            'helper' => 'Inactive categories are hidden from dropdowns but preserved in historical records.',
            'usage' => 'training dropdowns',
            'add_label' => 'New category name',
            'add_button' => 'Add category',
            'placeholder' => 'e.g. Youth Development',
            'singular' => 'category',
            'plural' => 'categories',
        ],
        'knowledge-categories' => [
            'type' => Category::TYPE_KNOWLEDGE,
            'label' => 'Knowledge Categories',
            'icon' => 'book-open',
            'route' => 'unit-director.catalogs.knowledge-categories',
            'title' => 'Knowledge Categories',
            'subtitle' => 'Create, rename, and deactivate knowledge categories used to organize reference materials across Staff Training and Management System.',
            'card_title' => 'Category management',
            'helper' => 'Inactive categories are hidden from dropdowns but preserved in historical records.',
            'usage' => 'knowledge dropdowns',
            'add_label' => 'New category name',
            'add_button' => 'Add category',
            'placeholder' => 'e.g. Policy and Governance',
            'singular' => 'category',
            'plural' => 'categories',
        ],
        'competencies' => [
            'type' => Category::TYPE_COMPETENCY,
            'label' => 'Competencies',
            'icon' => 'badge-check',
            'route' => 'unit-director.catalogs.competencies',
            'title' => 'Competencies',
            'subtitle' => 'Create, rename, and deactivate competency values used in staff competency assessments across Staff Training and Management System.',
            'card_title' => 'Competency management',
            'helper' => 'Inactive competencies are hidden from dropdowns but preserved in historical records.',
            'usage' => 'competency dropdowns',
            'add_label' => 'New competency name',
            'add_button' => 'Add competency',
            'placeholder' => 'e.g. Data Analysis',
            'singular' => 'competency',
            'plural' => 'competencies',
        ],
    ];

    public function index(string $section): View
    {
        $catalogKey = array_key_exists($section, self::SECTIONS) ? $section : 'training-categories';
        $type = self::SECTIONS[$catalogKey]['type'];

        $items = Category::ofType($type)
            ->orderBy('name')
            ->get()
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'active' => $category->is_active,
            ])->all();

        $catalogSections = [];
        foreach (self::SECTIONS as $key => $config) {
            $catalogSections[$key] = $config;
            $catalogSections[$key]['items'] = $key === $catalogKey ? $items : [];
        }

        $page = $catalogSections[$catalogKey];
        $totalCount = count($items);

        return view('unit-director.catalogs', compact('section', 'catalogSections', 'catalogKey', 'page', 'totalCount'));
    }

    public function store(Request $request, string $section): JsonResponse|RedirectResponse
    {
        $config = self::SECTIONS[$section] ?? null;
        abort_unless($config, 404);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:150',
                Rule::unique('categories', 'name')->where('type', $config['type']),
            ],
        ]);

        $category = Category::create([
            'type' => $config['type'],
            'name' => trim(preg_replace('/\s+/', ' ', $data['name'])),
            'is_active' => true,
        ]);

        AuditService::record($request->user(), 'catalog-change', 'Added '.$config['singular'].' "'.$category->name.'" to '.$config['label'].'.');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $category->name.' added to '.$config['label'].'.',
                'item' => ['id' => $category->id, 'name' => $category->name, 'active' => true],
            ]);
        }

        return back()->with('status', 'Category added.');
    }

    public function update(Request $request, string $section, Category $category): JsonResponse|RedirectResponse
    {
        $config = self::SECTIONS[$section] ?? null;
        abort_unless($config && $category->type === $config['type'], 404);

        $data = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'min:2',
                'max:150',
                Rule::unique('categories', 'name')
                    ->where('type', $config['type'])
                    ->ignore($category->id),
            ],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $oldName = $category->name;

        if (isset($data['name'])) {
            $category->name = trim(preg_replace('/\s+/', ' ', $data['name']));
        }

        if (array_key_exists('is_active', $data)) {
            $category->is_active = (bool) $data['is_active'];
        }

        $category->save();

        $summary = isset($data['name']) && $category->name !== $oldName
            ? 'Renamed '.$config['singular'].' "'.$oldName.'" to "'.$category->name.'".'
            : ($category->is_active ? 'Activated ' : 'Deactivated ').$config['singular'].' "'.$category->name.'".';

        AuditService::record($request->user(), 'catalog-change', $summary);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => isset($data['name']) ? $oldName.' renamed to '.$category->name.'.' : $category->name.($category->is_active ? ' is active again.' : ' deactivated.'),
                'item' => ['id' => $category->id, 'name' => $category->name, 'active' => $category->is_active],
            ]);
        }

        return back()->with('status', 'Category updated.');
    }
}
