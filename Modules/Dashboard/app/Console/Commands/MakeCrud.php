<?php

namespace Modules\Dashboard\App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeCrud extends Command
{
    protected $signature = 'dashboard:make-crud
        {model-path : Full model class path (e.g., App\\Models\\Post or Modules\\Blog\\Models\\Post)}
        {plural : Plural name for routes/views (e.g., posts)}
        {singular-ar : Arabic singular name (e.g., مقالة)}
        {plural-ar : Arabic plural name (e.g., المقالات)}
        {singular-en? : English singular name (optional, e.g., Post)}
        {plural-en? : English plural name (optional, e.g., Posts)}';

    protected $description = 'Generate full CRUD (controller, requests, views, search scope, routes, translations, sidebar) for a model in Dashboard module.';

    protected Filesystem $files;

    public function __construct()
    {
        parent::__construct();
        $this->files = new Filesystem;
    }

    public function handle(): int
    {
        // Get arguments
        $modelClass = $this->argument('model-path');
        $modelClass = preg_replace('/\\\\+/', '\\', $modelClass); // Fix double backslashes

        $routePrefix = $this->argument('plural'); // e.g. posts
        $singular = Str::singular($routePrefix); // e.g. post

        $names = [
            'ar' => $this->argument('singular-ar'),
            'ar_plural' => $this->argument('plural-ar'),
            'en' => $this->argument('singular-en') ?? Str::studly($singular),
            'en_plural' => $this->argument('plural-en') ?? Str::studly($routePrefix),
        ];

        // Extract model name from FQN
        $model = class_basename($modelClass); // e.g. Post
        $studlyPlural = Str::studly($routePrefix); // e.g. Posts

        // Determine model path
        $modelPath = $this->getModelPath($modelClass);

        $viewDir = module_path('Dashboard', 'resources/views/'.$routePrefix);

        // Parse migration to infer fields
        $schema = $this->parseMigrationSchema($routePrefix);
        if (empty($schema['columns'])) {
            $this->warn('Could not infer columns from migrations. Proceeding with default name/email/phone fields.');
            $schema['columns'] = [
                ['name' => 'name', 'type' => 'string'],
                ['name' => 'email', 'type' => 'string'],
                ['name' => 'phone', 'type' => 'string'],
                ['name' => 'is_active', 'type' => 'boolean'],
            ];
        }

        // Detect foreign keys for select dropdowns
        $foreigns = $this->detectForeigns($schema['columns']);

        // 1) Controller
        $this->generateController($model, $studlyPlural, $modelClass, $routePrefix, $schema, $foreigns);
        // 2) Requests
        $this->generateRequests($model, $schema);
        // 3) Filter class
        $this->generateFilter($model, $schema);
        // 4) Views
        $this->generateViews($model, $names, $routePrefix, $schema, $foreigns);
        // 5) Routes
        $this->appendRoutes($routePrefix, $model, $studlyPlural);
        // 6) Sidebar
        $this->appendSidebar($routePrefix, $names['ar_plural']);
        // 7) Translations
        $this->writeTranslations($routePrefix, $names, $schema);
        // 8) Model fillable
        $this->ensureModel($modelPath, $modelClass, $schema);

        // 9) Add search scope to model
        $this->addSearchScopeToModel($modelPath, $schema);

        $this->info('CRUD generation completed.');

        return Command::SUCCESS;
    }

    /**
     * Get the file path for a model class
     */
    protected function getModelPath(string $modelClass): string
    {
        // Check if it's in app/Models
        if (str_starts_with($modelClass, 'App\\Models\\')) {
            return base_path('app/Models/'.class_basename($modelClass).'.php');
        }

        // Check if it's in Modules (e.g., Modules\Setting\Models\Region)
        if (str_starts_with($modelClass, 'Modules\\')) {
            // Convert Modules\Setting\Models\Region to Modules/Setting/app/Models/Region.php
            $parts = explode('\\', $modelClass);
            if (count($parts) >= 4 && $parts[0] === 'Modules' && $parts[2] === 'Models') {
                $moduleName = $parts[1]; // e.g., Seeting
                $modelName = $parts[3]; // e.g., Region

                return base_path("Modules/{$moduleName}/app/Models/{$modelName}.php");
            }
        }

        // Default to app/Models
        return base_path('app/Models/'.class_basename($modelClass).'.php');
    }

    protected function parseMigrationSchema(string $table): array
    {
        $paths = [
            base_path('database/migrations'),
            base_path('Modules'),
        ];
        $columns = [];

        // First pass: match Schema::create('<table>') signature
        foreach ($paths as $path) {
            if (! is_dir($path)) {
                continue;
            }
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path)) as $file) {
                /** @var \SplFileInfo $file */
                if (! $file->isFile() || $file->getExtension() !== 'php') {
                    continue;
                }
                $content = @file_get_contents($file->getPathname());
                if (! $content) {
                    continue;
                }
                if (preg_match('/Schema::create\(\s*[\'\"]'.preg_quote($table, '/').'[\'\"]\s*,\s*function\s*\(\\?Blueprint/mi', $content)) {
                    preg_match_all('/\$table->([a-zA-Z_]+)\(\s*[\'\"]([a-zA-Z0-9_]+)[\'\"]\s*[\),]/m', $content, $matches, PREG_SET_ORDER);
                    foreach ($matches as $m) {
                        $type = $m[1];
                        $name = $m[2];
                        if (in_array($name, ['id', 'remember_token'])) {
                            continue;
                        }
                        if (in_array($type, ['timestamps', 'softDeletes'])) {
                            continue;
                        }
                        $columns[] = ['name' => $name, 'type' => $type];
                    }
                    break 2;
                }
            }
        }

        // Fallback: parse any migration referencing the table name
        if (empty($columns)) {
            foreach ($paths as $path) {
                if (! is_dir($path)) {
                    continue;
                }
                foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path)) as $file) {
                    if (! $file->isFile() || $file->getExtension() !== 'php') {
                        continue;
                    }
                    $content = @file_get_contents($file->getPathname());
                    if (! $content) {
                        continue;
                    }
                    if (stripos($content, "'".$table."'") === false && stripos($content, '"'.$table.'"') === false) {
                        continue;
                    }

                    preg_match_all('/\$table->([a-zA-Z_]+)\(\s*[\'\"]([a-zA-Z0-9_]+)[\'\"]\s*[\),]/m', $content, $matches, PREG_SET_ORDER);
                    foreach ($matches as $m) {
                        $type = $m[1];
                        $name = $m[2];
                        if (in_array($name, ['id', 'remember_token'])) {
                            continue;
                        }
                        if (in_array($type, ['timestamps', 'softDeletes'])) {
                            continue;
                        }
                        $columns[] = ['name' => $name, 'type' => $type];
                    }
                    if (! empty($columns)) {
                        break 2;
                    }
                }
            }
        }

        return ['columns' => $columns];

    }

    protected function resolveModelClass(string $model): ?string
    {
        $studly = Str::studly($model);
        $paths = [base_path('Modules'), base_path('app')];
        foreach ($paths as $path) {
            if (! is_dir($path)) {
                continue;
            }
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path)) as $file) {
                /** @var \SplFileInfo $file */
                if (! $file->isFile() || $file->getExtension() !== 'php') {
                    continue;
                }
                $content = @file_get_contents($file->getPathname());
                if (! $content) {
                    continue;
                }
                if (preg_match('/class\s+'.preg_quote($studly, '/').'\s+extends\s+\\?Illuminate\\Database\\Eloquent\\Model\b/i', $content)) {
                    if (preg_match('/namespace\s+([^;]+);/i', $content, $ns)) {
                        return trim($ns[1]).'\\'.$studly;
                    }
                }
            }
        }

        return null;
    }

    protected function detectForeigns(array $columns): array
    {
        $foreigns = [];
        foreach ($columns as $c) {
            $name = $c['name'];
            $type = $c['type'] ?? 'string';
            if (str_ends_with($name, '_id') || in_array($type, ['foreignId', 'unsignedBigInteger'])) {
                $base = Str::before($name, '_id');
                $var = Str::plural($base);
                $relatedModel = Str::studly($base);
                $foreigns[$name] = [
                    'var' => $var,
                    'model' => $this->resolveModelClass($relatedModel) ?? ('App\\Models\\'.$relatedModel),
                    'display' => 'name',
                ];
            }
        }

        return $foreigns;
    }

    protected function generateController(string $model, string $studlyPlural, string $modelClass, string $routePrefix, array $schema, array $foreigns = []): void
    {
        $ns = 'Modules\\Dashboard\\App\\Http\\Controllers';
        $controllerClass = Str::studly($model).'Controller';
        $path = module_path('Dashboard', 'app/Http/Controllers/'.$controllerClass.'.php');
        $this->info('Generating controller: '.$path);
        if ($this->files->exists($path)) {
            $this->warn('Controller exists: '.$path);

            return;
        }

        $messageKey = 'dashboard::'.$routePrefix.'.messages';
        $imports = [];
        $imports[] = 'use App\\Http\\Controllers\\Controller;';
        $imports[] = 'use '.$modelClass.';';
        $imports[] = 'use Illuminate\\Http\\Request;';
        foreach ($foreigns as $info) {
            $imports[] = 'use '.$info['model'].';';
        }
        $importsStr = implode("\n", $imports);

        $createAssign = '';
        $editAssign = '';
        $compactCreate = [];
        $compactEdit = ['item'];
        foreach ($foreigns as $col => $info) {
            $var = $info['var'];
            $createAssign .= '        $'.$var.' = '.$info['model'].'::all();'."\n";
            $editAssign .= '        $'.$var.' = '.$info['model'].'::all();'."\n";
            $compactCreate[] = $var;
            $compactEdit[] = $var;
        }
        $compactCreateStr = empty($compactCreate) ? '' : ("compact('".implode("','", $compactCreate)."')");
        $compactEditStr = "compact('".implode("','", $compactEdit)."')";
        $createReturnLine = '        return view(\'dashboard::'.$routePrefix.'.create\''.(empty($compactCreateStr) ? '' : (', '.$compactCreateStr)).');';
        $editReturnLine = '        return view(\'dashboard::'.$routePrefix.'.edit\', '.$compactEditStr.');';

        // Build allowed sort fields (id + all sortable columns)
        $allowedSortFields = ['id', 'created_at'];
        foreach ($schema['columns'] as $col) {
            $name = $col['name'];
            if (! in_array($name, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                $allowedSortFields[] = $name;
            }
        }
        $allowedSortStr = "['".implode("', '", $allowedSortFields)."']";

        // Prefer external controller stub if present
        $stubPath = module_path('Dashboard', 'stubs/crud/controller.stub');
        if (file_exists($stubPath)) {
            $tpl = file_get_contents($stubPath);
            $tpl = strtr($tpl, [
                '{{NS}}' => $ns,
                '{{IMPORTS}}' => $importsStr,
                '{{MODEL}}' => Str::studly($model),
                '{{CONTROLLER_CLASS}}' => $controllerClass,
                '{{MODEL_CLASS}}' => $modelClass,
                '{{ROUTE_PREFIX}}' => $routePrefix,
                '{{MESSAGE_KEY}}' => $messageKey,
                '{{CREATE_ASSIGN}}' => rtrim($createAssign),
                '{{EDIT_ASSIGN}}' => rtrim($editAssign),
                '{{CREATE_RETURN_LINE}}' => $createReturnLine,
                '{{EDIT_RETURN_LINE}}' => $editReturnLine,
                '{{ALLOWED_SORT}}' => $allowedSortStr,
            ]);
        } else {
            $tpl = <<<'CTRL'
<?php

namespace {{NS}};

{{IMPORTS}}
use Modules\Dashboard\Http\Requests\{{MODEL}}\{{MODEL}}StoreRequest;
use Modules\Dashboard\Http\Requests\{{MODEL}}\{{MODEL}}UpdateRequest;

class {{CONTROLLER_CLASS}} extends Controller
{
    /**
     * Display a listing of the resource
     */
    public function index(Request $request)
    {
        // Handle AJAX requests by returning rendered table HTML
        if ($request->ajax()) {
            $query = {{MODEL_CLASS}}::query()->search($request->all());

            // Sorting
            $sortBy = $request->get('sort_by', 'id');
            $sortDir = $request->get('sort_dir', 'desc') === 'asc' ? 'asc' : 'desc';
            $allowedSort = {{ALLOWED_SORT}};
            if (!in_array($sortBy, $allowedSort, true)) {
                $sortBy = 'id';
            }
            $query->orderBy($sortBy, $sortDir);

            // Pagination
            $perPage = (int) $request->get('per_page', 10);
            $items = $query->paginate($perPage)->appends($request->query());

            $html = view('dashboard::{{ROUTE_PREFIX}}.partials.table', compact('items'))->render();
            return response()->json(['html' => $html]);
        }

        // Non-AJAX: initial page render with default dataset
        $items = {{MODEL_CLASS}}::query()->search($request->all())
            ->orderBy('id', 'desc')
            ->paginate((int) $request->get('per_page', 10))
            ->appends($request->query());

        return view('dashboard::{{ROUTE_PREFIX}}.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource
     */
    public function create()
    {
{{CREATE_ASSIGN}}
{{CREATE_RETURN_LINE}}
    }

    /**
     * Store a newly created resource in storage
     */
    public function store({{MODEL}}StoreRequest $request)
    {
        $data = $request->validated();
        {{MODEL_CLASS}}::create($data);
        noty()->success(__("{{MESSAGE_KEY}}.created_success"));
        return to_route('dashboard.{{ROUTE_PREFIX}}.index');
    }

    /**
     * Show the form for editing the specified resource
     */
    public function edit($id)
    {
        $item = {{MODEL_CLASS}}::findOrFail($id);
{{EDIT_ASSIGN}}
{{EDIT_RETURN_LINE}}
    }

    /**
     * Update the specified resource in storage
     */
    public function update({{MODEL}}UpdateRequest $request, $id)
    {
        $item = {{MODEL_CLASS}}::findOrFail($id);
        $data = $request->validated();
        $item->update($data);
        noty()->success(__("{{MESSAGE_KEY}}.updated_success"));
        return to_route('dashboard.{{ROUTE_PREFIX}}.index');
    }

    /**
     * Remove the specified resource from storage (AJAX)
     */
    public function destroy($id)
    {
        $item = {{MODEL_CLASS}}::find($id);
        if (!$item) {
            return response()->json(['ok' => false, 'message' => 'العنصر غير موجود'], 404);
        }
        $item->delete();

        return response()->json(['ok' => true]);
    }

    /**
     * Bulk delete resources (AJAX)
     */
    public function bulkDestroy(Request $request)
    {
        $ids = (array) $request->input('ids', []);
        $ids = array_filter(array_map('intval', $ids), fn($n) => $n > 0);
        if (count($ids) === 0) {
            return response()->json(['ok' => false, 'message' => 'يرجى تحديد العناصر المراد حذفها'], 422);
        }
        {{MODEL_CLASS}}::whereIn('id', $ids)->delete();

        return response()->json(['ok' => true, 'deleted' => count($ids)]);
    }
}
CTRL;
            $tpl = strtr($tpl, [
                '{{NS}}' => $ns,
                '{{IMPORTS}}' => $importsStr,
                '{{MODEL}}' => Str::studly($model),
                '{{CONTROLLER_CLASS}}' => $controllerClass,
                '{{MODEL_CLASS}}' => $modelClass,
                '{{ROUTE_PREFIX}}' => $routePrefix,
                '{{MESSAGE_KEY}}' => $messageKey,
                '{{CREATE_ASSIGN}}' => rtrim($createAssign),
                '{{EDIT_ASSIGN}}' => rtrim($editAssign),
                '{{CREATE_RETURN_LINE}}' => $createReturnLine,
                '{{EDIT_RETURN_LINE}}' => $editReturnLine,
                '{{ALLOWED_SORT}}' => $allowedSortStr,
            ]);
        }

        $bytes = $this->files->put($path, $tpl);
        $this->info('Controller created: '.$path.' ('.$bytes.' bytes)');
    }

    protected function generateRequests(string $model, array $schema): void
    {
        $base = module_path('Dashboard', 'app/Http/Requests/'.$model);
        $this->files->ensureDirectoryExists($base);

        $rules = $this->buildValidationRules($schema['columns']);
        $storePath = $base.'/'.$model.'StoreRequest.php';
        $updatePath = $base.'/'.$model.'UpdateRequest.php';
        foreach ([['Store', $storePath], ['Update', $updatePath]] as [$type,$path]) {
            if ($this->files->exists($path)) {
                $this->warn('Request exists: '.$path);

                continue;
            }
            $class = $model.$type.'Request';
            $stubFile = module_path('Dashboard', 'stubs/crud/'.strtolower($type).'_request.stub');
            if (file_exists($stubFile)) {
                $stub = file_get_contents($stubFile);
                $content = strtr($stub, [
                    '{{MODEL}}' => Str::studly($model),
                    '{{CLASS}}' => $class,
                    '{{RULES}}' => $rules,
                ]);
            } else {
                $content = <<<PHP
<?php

namespace Modules\\Dashboard\\Http\\Requests\\$model;

use App\\Http\\Requests\\BasicAdminRequest;

class $class extends BasicAdminRequest
{
    public function rules(): array { return $rules; }
}
PHP;
            }
            $this->files->put($path, $content);
            $this->info('Request created: '.$path);
        }
    }

    protected function buildValidationRules(array $columns): string
    {
        $out = [];
        foreach ($columns as $col) {
            $name = $col['name'];
            $type = $col['type'];
            if (in_array($name, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }
            $rules = [];
            $rules[] = 'nullable';
            switch ($type) {
                case 'string': $rules[] = 'string';
                    $rules[] = 'max:255';
                    break;
                case 'text': $rules[] = 'string';
                    break;
                case 'integer': case 'bigInteger': case 'unsignedBigInteger': $rules[] = 'integer';
                    break;
                case 'boolean': $rules[] = 'boolean';
                    break;
                case 'date': case 'dateTime': $rules[] = 'date';
                    break;
                case 'decimal': case 'double': case 'float': $rules[] = 'numeric';
                    break;
                default: $rules[] = 'sometimes';
                    break;
            }
            $out[$name] = implode('|', $rules);
        }
        $arr = var_export($out, true);

        return $arr;
    }

    protected function generateFilter(string $model, array $schema): void
    {
        $ns = 'Modules\\Dashboard\\Filters';
        $path = module_path('Dashboard', 'app/Filters/'.$model.'Filter.php');
        $this->files->ensureDirectoryExists(dirname($path));
        if ($this->files->exists($path)) {
            $this->warn('Filter exists: '.$path);

            return;
        }
        $conds = $this->buildFilterConditions($schema['columns']);
        $tpl = <<<PHP
<?php

namespace $ns;

class {$model}Filter
{
    public static function apply(\$query, array \$filters = [])
    {
        $conds
        return \$query;
    }
}
PHP;
        $tpl = str_replace('$conds', $conds, $tpl);
        $this->files->put($path, $tpl);
        $this->info('Filter created: '.$path);
    }

    protected function buildFilterConditions(array $columns): string
    {
        $lines = [];
        $lines[] = '        if ($q = $filters[\'q\'] ?? null) { $query->where(function($s) use ($q){ $s->where(\'id\',\'like\', \'%\'.$q.\'%\'); }); }';
        foreach ($columns as $c) {
            $name = $c['name'];
            $type = $c['type'];
            if (in_array($name, ['created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }
            if ($type === 'string' || $type === 'text') {
                $lines[] = '        if (isset($filters[\''.$name.'\'])) { $query->where(\''.$name.'\',\'like\', \'%\'.$filters[\''.$name.'\'].\'%\'); }';
            } elseif ($type === 'boolean') {
                $lines[] = '        if (isset($filters[\''.$name.'\'])) { $query->where(\''.$name.'\', (bool) $filters[\''.$name.'\']); }';
            } elseif (in_array($type, ['integer', 'bigInteger', 'unsignedBigInteger', 'decimal', 'double', 'float'])) {
                $lines[] = '        if (isset($filters[\''.$name.'\'])) { $query->where(\''.$name.'\', $filters[\''.$name.'\']); }';
            } elseif (in_array($type, ['date', 'dateTime'])) {
                $lines[] = '        if (!empty($filters[\''.$name.'_from\'])) { $query->whereDate(\''.$name.'\',\'>=\', $filters[\''.$name.'_from\']); }';
                $lines[] = '        if (!empty($filters[\''.$name.'_to\'])) { $query->whereDate(\''.$name.'\',\'<=\', $filters[\''.$name.'_to\']); }';
            }
        }

        return implode("\n", $lines)."\n";
    }

    protected function generateViews(string $model, array $names, string $routePrefix, array $schema, array $foreigns = []): void
    {
        // Directories
        $base = module_path('Dashboard', 'resources/views/'.$routePrefix);
        $partials = $base.'/partials';
        $this->files->ensureDirectoryExists($partials);

        // Index view - following countries/users pattern
        $index = <<<BLADE
@extends('dashboard::layouts.master')

@section('title', '{$names['ar_plural']} - القائمة')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.{$routePrefix}.index') }}">{$names['ar_plural']}</a></li>
    <li class="breadcrumb-item active">القائمة</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.{$routePrefix}.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        إضافة جديد
    </a>
@endsection

@section('content')
    @php
        \$statusOptions = [
            ['value' => '', 'label' => 'الكل'],
        ];
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                @include('dashboard::shared.filters', [
                    'prefix' => '{$routePrefix}',
                    'statusOptions' => \$statusOptions,
                    'extraFilters' => [],
                    'showPerPage' => false,
                ])
            </div>

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-table"></i>
                        <span class="fw-bold">قائمة {$names['ar_plural']}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <label for="{$routePrefix}-per-page" class="form-label small mb-0">عدد الصفوف</label>
                        <select id="{$routePrefix}-per-page" class="form-select form-select-sm" style="min-width: 80px;">
                            @foreach([10,25,50,100] as \$n)
                                <option value="{{ \$n }}" {{ (request('per_page', 10)==\$n) ? 'selected' : '' }}>{{ \$n }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="{$routePrefix}-table-wrapper" class="p-3 pt-0">
                    @include('dashboard::{$routePrefix}.partials.table', ['items' => \$items])
                </div>
            </div>

            @include('dashboard::shared.confirm_modals')
        </div>
    </div>
@endsection

@push('scripts')
@include('dashboard::shared.delete_js')
<script>
  // Simple AJAX updater for {$names['en_plural']} table using index route
  (function(){
    const route = @json(route('dashboard.{$routePrefix}.index'));
    const \$wrapper = document.getElementById('{$routePrefix}-table-wrapper');
    const \$search = document.getElementById('{$routePrefix}-search');
    const \$perPage = document.getElementById('{$routePrefix}-per-page');
    const \$status = document.getElementById('{$routePrefix}-status');
    const \$dateFrom = document.getElementById('{$routePrefix}-date-from');
    const \$dateTo = document.getElementById('{$routePrefix}-date-to');
    const \$bulkBtn = document.getElementById('{$routePrefix}-delete-selected');
    let sortBy = 'id';
    let sortDir = 'desc';
    let page = 1;

    function buildQuery(){
      const p = new URLSearchParams();
      const q = \$search?.value?.trim(); if(q) p.set('q', q);
      const s = \$status?.value; if(s !== undefined) p.set('status', s);
      const df = \$dateFrom?.value; if(df) p.set('date_from', df);
      const dt = \$dateTo?.value; if(dt) p.set('date_to', dt);
      p.set('sort_by', sortBy);
      p.set('sort_dir', sortDir);
      p.set('per_page', \$perPage.value);
      p.set('page', page);
      return p.toString();
    }

    async function refresh(){
      try{
        const res = await fetch(`\${route}?\${buildQuery()}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if(!res.ok) throw new Error('Network error');
        const json = await res.json();
        \$wrapper.innerHTML = json.html;
        attachTableEvents();
        attachSelectionListeners();
        // Re-attach DeleteManager after table refresh
        const dm = new DeleteManager({
          baseUrl: route,
          bulkUrl: route,
          wrapperSelector: '#{$routePrefix}-table-wrapper',
          selectAllId: '#select-all',
          rowCheckboxClass: '.row-select',
          deleteOneBtnClass: '.delete-one-btn',
          bulkDeleteBtnId: '#{$routePrefix}-delete-selected',
          refreshFn: refresh,
          singleModalId: '#deleteOneModal',
          bulkModalId: '#deleteAllModal',
          singleConfirmId: '#confirmDeleteOne',
          bulkConfirmId: '#confirmDeleteAll'
        });
        dm.attach();

        // Toggle bulk delete visibility based on selection
        toggleBulkVisibility();
      }catch(err){
        console.error(err);
        \$wrapper.innerHTML = '<div class="text-danger">تعذر تحميل البيانات</div>';
      }
    }

    let t;
    \$search && \$search.addEventListener('input', () => { clearTimeout(t); t = setTimeout(()=>{ page = 1; refresh(); }, 300); });
    \$perPage && \$perPage.addEventListener('change', () => { page = 1; refresh(); });
    \$status && \$status.addEventListener('change', () => { page = 1; refresh(); });
    \$dateFrom && \$dateFrom.addEventListener('change', () => { page = 1; refresh(); });
    \$dateTo && \$dateTo.addEventListener('change', () => { page = 1; refresh(); });

    function toggleBulkVisibility(){
      const selected = Array.from(\$wrapper.querySelectorAll('.row-select')).filter(cb => cb.checked).length;
      if(selected > 0){ \$bulkBtn?.classList.remove('d-none'); }
      else { \$bulkBtn?.classList.add('d-none'); }
    }

    function attachTableEvents(){
      const table = document.getElementById('{$routePrefix}-table');
      if(!table) return;
      Array.from(table.querySelectorAll('th[data-sortable="1"]')).forEach(th => {
        const key = th.getAttribute('data-key');
        const asc = th.querySelector('.sort-asc');
        const desc = th.querySelector('.sort-desc');
        asc && asc.addEventListener('click', (e) => { e.preventDefault(); sortBy = key; sortDir = 'asc'; page = 1; refresh(); });
        desc && desc.addEventListener('click', (e) => { e.preventDefault(); sortBy = key; sortDir = 'desc'; page = 1; refresh(); });
      });
    }

    function attachSelectionListeners(){
      // Delegate change events for select-all and row checkboxes
      if(!\$wrapper.dataset.selDelegated){
        \$wrapper.addEventListener('change', (e) => {
          if(e.target.matches('#select-all') || e.target.matches('.row-select')){
            toggleBulkVisibility();
          }
        });
        \$wrapper.dataset.selDelegated = '1';
      }
    }

    // Initial
    attachTableEvents();
    attachSelectionListeners();
    // Initialize DeleteManager on first load
    const dm = new DeleteManager({
      baseUrl: route,
      bulkUrl: route,
      wrapperSelector: '#{$routePrefix}-table-wrapper',
      selectAllId: '#select-all',
      rowCheckboxClass: '.row-select',
      deleteOneBtnClass: '.delete-one-btn',
      bulkDeleteBtnId: '#{$routePrefix}-delete-selected',
      refreshFn: refresh,
      singleModalId: '#deleteOneModal',
      bulkModalId: '#deleteAllModal',
      singleConfirmId: '#confirmDeleteOne',
      bulkConfirmId: '#confirmDeleteAll'
    });
    dm.attach();

    // Initial bulk visibility
    toggleBulkVisibility();
  })();
</script>
@endpush
BLADE;
        // Prefer shared stub for index if present
        $indexStub = module_path('Dashboard', 'stubs/crud/index.blade.stub');
        if (file_exists($indexStub)) {
            $index = strtr(file_get_contents($indexStub), [
                '{{ROUTE_PREFIX}}' => $routePrefix,
                '{{AR_PLURAL}}' => $names['ar_plural'],
            ]);
        }
        $this->files->put($base.'/index.blade.php', $index);

        // Table partial - following countries pattern with sortable headers
        $headersArray = [];
        $headersArray[] = "['label' => '', 'key' => 'select', 'sortable' => false]";
        $headersArray[] = "['label' => '#', 'key' => 'id', 'sortable' => true]";

        $rowCells = [];
        $rowCells[] = '<td><input type="checkbox" class="row-select" value="{{ $i->id }}" /></td>';
        $rowCells[] = '<td>{{ $i->id }}</td>';

        foreach ($schema['columns'] as $c) {
            $name = $c['name'];
            if (in_array($name, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }
            $label = Str::ucfirst(str_replace('_', ' ', $name));
            $headersArray[] = "['label' => '$label', 'key' => '$name', 'sortable' => true]";

            // Handle boolean fields with badges
            if ($c['type'] === 'boolean') {
                $rowCells[] = '<td><span class="badge {{ $i->'.$name.' ? \'bg-success\' : \'bg-danger\' }}">{{ $i->'.$name.' ? \'نشط\' : \'غير نشط\' }}</span></td>';
            } else {
                $rowCells[] = '<td>{{ $i->'.$name.' }}</td>';
            }
        }

        $headersArray[] = "['label' => 'الإجراءات', 'key' => 'actions', 'sortable' => false]";
        $headersArrayStr = implode(",\n    ", $headersArray);
        $rowCellsStr = implode("\n          ", $rowCells);

        $table = <<<BLADE
@php
  \$headers = [
    $headersArrayStr,
  ];
  \$current = \$items->currentPage();
  \$last = \$items->lastPage();
  \$total = \$items->total();
  \$from = \$items->firstItem();
  \$to = \$items->lastItem();
@endphp

<div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="{$routePrefix}-table">
    <thead>
      <tr>
        @foreach(\$headers as \$h)
          <th scope="col" data-key="{{ \$h['key'] }}" data-sortable="{{ \$h['sortable'] ? 1 : 0 }}" class="{{ \$h['key'] === 'actions' ? 'text-center' : '' }}">
            <div class="d-flex align-items-center gap-2 {{ \$h['key'] === 'actions' ? 'justify-content-center' : '' }}">
              @if(\$h['key'] === 'select')
                <input type="checkbox" id="select-all" />
              @else
                <span>{{ \$h['label'] }}</span>
              @endif
              @if(\$h['sortable'])
                <span class="text-nowrap">
                  <a href="#" class="text-secondary sort-asc" title="@lang('dashboard::global.sort_asc')"><i class="bi bi-arrow-up"></i></a>
                  <a href="#" class="text-secondary sort-desc" title="@lang('dashboard::global.sort_desc')"><i class="bi bi-arrow-down"></i></a>
                </span>
              @endif
            </div>
          </th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @forelse(\$items as \$i)
        <tr>
          $rowCellsStr
          <td class="text-center">
            <div class="btn-group" role="group">
              <a href="{{ route('dashboard.{$routePrefix}.edit', \$i->id) }}" class="btn btn-sm btn-outline-primary" title="@lang('dashboard::global.edit')">
                <i class="bi bi-pencil"></i>
              </a>
              <button type="button" class="btn btn-sm btn-outline-danger delete-one-btn" data-id="{{ \$i->id }}" title="@lang('dashboard::global.delete')">
                <i class="bi bi-trash"></i>
              </button>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="{{ count(\$headers) }}" class="text-center text-muted">@lang('dashboard::global.no_data')</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="card-footer d-flex align-items-center justify-content-between mt-3">
  <div class="text-muted small">@lang('dashboard::global.showing') {{ \$from }}–{{ \$to }} @lang('dashboard::global.of') {{ \$total }}</div>
  <ul class="pagination pagination-sm mb-0">
    {{-- Previous --}}
    <li class="page-item {{ \$current <= 1 ? 'disabled' : '' }}">
      <a class="page-link" data-page="{{ \$current - 1 }}" href="#">@lang('dashboard::global.previous')</a>
    </li>
    {{-- Windowed pages --}}
    @php \$start = max(1, \$current - 2); \$end = min(\$last, \$current + 2); @endphp
    @for(\$p = \$start; \$p <= \$end; \$p++)
      <li class="page-item {{ \$p === \$current ? 'active' : '' }}">
        <a class="page-link" data-page="{{ \$p }}" href="#">{{ \$p }}</a>
      </li>
    @endfor
    {{-- Next --}}
    <li class="page-item {{ \$current >= \$last ? 'disabled' : '' }}">
      <a class="page-link" data-page="{{ \$current + 1 }}" href="#">@lang('dashboard::global.next')</a>
    </li>
  </ul>
</div>
BLADE;
        $this->files->put($partials.'/table.blade.php', $table);

        // Create - following countries/users pattern
        $formFields = $this->buildFormFields($schema['columns'], false, $foreigns);
        $create = <<<BLADE
@extends('dashboard::layouts.master')

@section('title', 'إضافة {$names['ar']}')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.{$routePrefix}.index') }}">{$names['ar_plural']}</a></li>
    <li class="breadcrumb-item active">إضافة</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">إضافة {$names['ar']}</h5>
            <a href="{{ route('dashboard.{$routePrefix}.index') }}" class="btn btn-outline-secondary">عودة للقائمة</a>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard.{$routePrefix}.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
$formFields
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-check-circle me-1"></i> حفظ</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
BLADE;
        // Prefer shared stub for create view if present
        $createStub = module_path('Dashboard', 'stubs/crud/create.blade.stub');
        if (file_exists($createStub)) {
            $create = strtr(file_get_contents($createStub), [
                '{{ROUTE_PREFIX}}' => $routePrefix,
                '{{AR_NAME}}' => $names['ar'],
                '{{AR_PLURAL}}' => $names['ar_plural'],
                '{{FORM_FIELDS}}' => $formFields,
            ]);
        }
        $this->files->put($base.'/create.blade.php', $create);

        // Edit - following countries/users pattern
        $editFields = $this->buildFormFields($schema['columns'], true, $foreigns);
        $edit = <<<BLADE
@extends('dashboard::layouts.master')

@section('title', 'تعديل {$names['ar']}')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.{$routePrefix}.index') }}">{$names['ar_plural']}</a></li>
    <li class="breadcrumb-item active">تعديل</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">تعديل {$names['ar']} #{{ \$item->id }}</h5>
            <a href="{{ route('dashboard.{$routePrefix}.index') }}" class="btn btn-outline-secondary">عودة للقائمة</a>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard.{$routePrefix}.update', \$item->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
$editFields
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-check-circle me-1"></i> تحديث</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
BLADE;
        // Prefer shared stub for edit view if present
        $editStub = module_path('Dashboard', 'stubs/crud/edit.blade.stub');
        if (file_exists($editStub)) {
            $edit = strtr(file_get_contents($editStub), [
                '{{ROUTE_PREFIX}}' => $routePrefix,
                '{{AR_NAME}}' => $names['ar'],
                '{{AR_PLURAL}}' => $names['ar_plural'],
                '{{FORM_FIELDS}}' => $editFields,
            ]);
        }
        $this->files->put($base.'/edit.blade.php', $edit);

        // Show
        $showRows = '';
        foreach ($schema['columns'] as $c) {
            if (in_array($c['name'], ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }
            $label = Str::ucfirst(str_replace('_', ' ', $c['name']));
            $showRows .= '<tr><th style="width:180px">'.$label.'</th><td>{{ $item->'.$c['name'].' }}</td></tr>'."\n";
        }
        $show = <<<BLADE
@extends('dashboard::layouts.master')
@section('title', 'عرض {$names['ar']}')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('dashboard.{$routePrefix}.index') }}">{$names['ar_plural']}</a></li><li class="breadcrumb-item active">عرض</li>@endsection
@section('content')
<div class="card"><div class="card-header d-flex justify-content-between align-items-center"><h5 class="mb-0">عرض {$names['ar']} #{{ \$item->id }}</h5><a href="{{ route('dashboard.{$routePrefix}.index') }}" class="btn btn-outline-secondary">عودة للقائمة</a></div>
<div class="card-body"><div class="table-responsive"><table class="table">$showRows</table></div></div></div>
@endsection
BLADE;
        $this->files->put($base.'/show.blade.php', $show);
    }

    protected function buildFormFields(array $columns, bool $isEdit = false, array $foreigns = []): string
    {
        $out = [];
        foreach ($columns as $col) {
            $name = $col['name'];
            $type = $col['type'];
            if (in_array($name, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }
            $label = Str::ucfirst(str_replace('_', ' ', $name));
            $value = $isEdit
                ? ' value="{{ old(\''.$name.'\', $item->'.$name.') }}"'
                : ' value="{{ old(\''.$name.'\') }}"';
            $common = " name=\"$name\" class=\"form-control\" placeholder=\"$label\"$value";
            $field = '';
            // Foreign key select dropdown
            if (isset($foreigns[$name])) {
                $var = $foreigns[$name]['var'];
                $selectedExpr = $isEdit
                    ? "{{ old('$name', $item->$name) }}"
                    : "{{ old('$name') }}";
                $field = '<select name="'.$name.'" class="form-select">'
                    .'<option value="">اختر</option>'
                    .'@foreach($'.$var.' as $opt)'
                    .'<option value="{{ $opt->id }}" '
                    .'{{ '.$selectedExpr.' == $opt->id ? "selected" : "" }}'
                    .'>{{ $opt->name }}</option>'
                    .'@endforeach'
                    .'</select>';
            } else {
                $isDescription = Str::contains(Str::lower($name), 'description') || Str::contains(Str::lower($name), 'desc');
                switch ($type) {
                    case 'text':
                        $field = "<textarea$common></textarea>";
                        break;
                    case 'string':
                        $field = $isDescription ? "<textarea$common></textarea>" : "<input type=\"text\"$common>";
                        break;
                    case 'boolean':
                        $field = "<select name=\"$name\" class=\"form-select\"><option value=\"1\">نعم</option><option value=\"0\">لا</option></select>";
                        break;
                    case 'integer': case 'bigInteger': case 'unsignedBigInteger':
                        $field = "<input type=\"number\"$common>";
                        break;
                    case 'date': case 'dateTime':
                        $field = "<input type=\"date\"$common>";
                        break;
                    case 'decimal': case 'double': case 'float':
                        $field = "<input type=\"number\" step=\"0.01\"$common>";
                        break;
                    default:
                        $field = "<input type=\"text\"$common>";
                        break;
                }
            }
            $out[] = "<div class=\"col-md-6\"><label class=\"form-label\">$label</label>$field</div>";
        }

        return implode("\n", $out);
    }

    protected function appendRoutes(string $routePrefix, string $model, string $studlyPlural): void
    {
        $routesFile = module_path('Dashboard', 'routes/web.php');
        $content = file_get_contents($routesFile);
        if (Str::contains($content, "Route::prefix('$routePrefix')->name('$routePrefix.')")) {
            $this->warn('Routes already exist for '.$routePrefix);

            return;
        }

        $controllerFqn = '\\Modules\\Dashboard\\Http\\Controllers\\'.Str::studly($model).'Controller::class';
        $insert = "\n\n"
            .'    // '.Str::studly($model)."\n"
            ."    Route::prefix('$routePrefix')->name('$routePrefix.')->group(function () {\n"
            ."        Route::get('/', [".$controllerFqn.", 'index'])->name('index');\n"
            ."        Route::get('/create', [".$controllerFqn.", 'create'])->name('create');\n"
            ."        Route::post('/', [".$controllerFqn.", 'store'])->name('store');\n"
            ."        Route::get('/{id}/edit', [".$controllerFqn.", 'edit'])->name('edit');\n"
            ."        Route::put('/{id}', [".$controllerFqn.", 'update'])->name('update');\n"
            ."        Route::delete('/', [".$controllerFqn.", 'bulkDestroy'])->name('bulkDestroy');\n"
            ."        Route::delete('/{id}', [".$controllerFqn.", 'destroy'])->name('destroy');\n"
            ."    });\n";

        // Insert within the dashboard group
        $startPos = strpos($content, "Route::prefix('dashboard')");
        if ($startPos === false) {
            // Fallback: append
            $content .= $insert;
        } else {
            // Find the closing of the dashboard group by matching the last "});" after start
            $afterStart = substr($content, $startPos);
            $endPosLocal = strrpos($afterStart, '});');
            if ($endPosLocal !== false) {
                $endPos = $startPos + $endPosLocal;
                // Insert before endPos
                $content = substr($content, 0, $endPos).$insert.substr($content, $endPos);
            } else {
                $content .= $insert;
            }
        }

        file_put_contents($routesFile, $content);
        $this->info('Routes appended inside dashboard group: '.$routesFile);
    }

    protected function appendSidebar(string $routePrefix, string $arabicName): void
    {
        $sidebar = module_path('Dashboard', 'resources/views/layouts/partials/sidebar.blade.php');
        if (! $this->files->exists($sidebar)) {
            $this->warn('Sidebar not found: '.$sidebar);

            return;
        }
        $content = file_get_contents($sidebar);
        if (Str::contains($content, "route('dashboard.$routePrefix.index')")) {
            $this->warn('Sidebar already contains menu for '.$routePrefix);

            return;
        }
        $entry = <<<BLADE

            <!-- {$arabicName} -->
            <li class="nav-item">
                <a href="{{ route('dashboard.$routePrefix.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.$routePrefix.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
                    <i class="bi bi-folder"></i>
                    <span class="me-2">{$arabicName}</span>
                </a>
            </li>
BLADE;
        // Append near Users menu
        $content = str_replace('<!-- Users -->', "<!-- Users -->\n$entry", $content);
        file_put_contents($sidebar, $content);
        $this->info('Sidebar updated: '.$sidebar);
    }

    protected function writeTranslations(string $plural, array $names, array $schema): void
    {
        $arPath = module_path('Dashboard', 'lang/ar/admin.php');
        $enPath = module_path('Dashboard', 'lang/en/admin.php');
        $this->files->ensureDirectoryExists(dirname($arPath));
        $this->files->ensureDirectoryExists(dirname($enPath));

        $fields = array_values(array_filter(array_map(fn ($c) => $c['name'], $schema['columns']), fn ($n) => ! in_array($n, ['id', 'created_at', 'updated_at', 'deleted_at'])));

        $ar = [
            $plural => [
                'name' => $names['ar_plural'],
                'messages' => [
                    'created_success' => 'تم إنشاء السجل بنجاح',
                    'updated_success' => 'تم تحديث السجل بنجاح',
                    'deleted_success' => 'تم حذف السجل بنجاح',
                    'bulk_deleted_success' => 'تم حذف المحدد بنجاح',
                ],
                'fields' => array_combine($fields, array_map(fn ($f) => Str::ucfirst(str_replace('_', ' ', $f)), $fields)),
            ],
        ];
        $en = [
            $plural => [
                'name' => $names['en_plural'],
                'messages' => [
                    'created_success' => 'Record created successfully',
                    'updated_success' => 'Record updated successfully',
                    'deleted_success' => 'Record deleted successfully',
                    'bulk_deleted_success' => 'Selected records deleted successfully',
                ],
                'fields' => array_combine($fields, array_map(fn ($f) => Str::ucfirst(str_replace('_', ' ', $f)), $fields)),
            ],
        ];

        $this->mergeLang($arPath, $ar);
        $this->mergeLang($enPath, $en);
        $this->info('Translations updated.');
    }

    protected function mergeLang(string $path, array $data): void
    {
        $existing = [];
        if ($this->files->exists($path)) {
            $existing = include $path;
            if (! is_array($existing)) {
                $existing = [];
            }
        }
        $merged = array_replace_recursive($existing, $data);
        $export = var_export($merged, true);
        $php = "<?php\n\nreturn $export;\n";
        $this->files->put($path, $php);
    }

    protected function ensureModel(string $modelPath, string $modelClass, array $schema): void
    {
        if ($this->files->exists($modelPath)) {
            $this->info('Model exists: '.$modelPath);

            return;
        }
        $fillable = array_values(array_filter(array_map(fn ($c) => $c['name'], $schema['columns']), fn ($n) => ! in_array($n, ['id', 'created_at', 'updated_at', 'deleted_at', 'remember_token'])));
        $fillableExport = var_export($fillable, true);
        $class = Str::afterLast($modelClass, '\\');
        $tpl = <<<PHP
<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;

class $class extends Model
{
    use HasFactory;
    protected \$fillable = $fillableExport;
}
PHP;
        $this->files->put($modelPath, $tpl);
        $this->info('Model created: '.$modelPath);
    }

    /**
     * Add search scope to model if it doesn't exist
     */
    protected function addSearchScopeToModel(string $modelPath, array $schema): void
    {
        if (! $this->files->exists($modelPath)) {
            $this->warn('Model file not found: '.$modelPath);

            return;
        }

        $content = $this->files->get($modelPath);

        // Check if scopeSearch already exists
        if (str_contains($content, 'function scopeSearch')) {
            $this->info('Search scope already exists in model.');

            return;
        }

        // Get searchable fields (text fields)
        $searchableFields = [];
        foreach ($schema['columns'] as $col) {
            $name = $col['name'];
            $type = $col['type'];
            if (in_array($name, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }
            if (in_array($type, ['string', 'text'])) {
                $searchableFields[] = $name;
            }
        }

        // Take first 3 searchable fields or default to name, email, phone
        $searchableFields = array_slice($searchableFields, 0, 3);
        if (empty($searchableFields)) {
            $searchableFields = ['name'];
        }

        // Build search conditions
        $searchConditions = [];
        foreach ($searchableFields as $field) {
            $searchConditions[] = "                ->orWhere('$field', 'like', \"%\$q%\")";
        }
        $searchConditionsStr = implode("\n", $searchConditions);

        // Check if model has is_active field for status filter
        $hasIsActive = collect($schema['columns'])->contains(fn ($c) => $c['name'] === 'is_active');

        $statusFilter = '';
        if ($hasIsActive) {
            $statusFilter = <<<'PHP'

        if (isset($filters['status']) && $filters['status'] !== '') {
            $status = $filters['status'];
            if ($status === 'نشط' || $status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'غير نشط' || $status === 'inactive') {
                $query->where('is_active', false);
            }
        }
PHP;
        }

        $searchScope = <<<PHP

    // Shared table search/filter scope
    public function scopeSearch(\$query, array \$filters = [])
    {
        \$q = \$filters['q'] ?? null;
        if (\$q) {
            \$query->where(function (\$sub) use (\$q) {
                \$sub->where('{$searchableFields[0]}', 'like', "%\$q%")
$searchConditionsStr;
            });
        }
$statusFilter

        // Date range (created_at)
        if (!empty(\$filters['date_from'])) {
            \$query->whereDate('created_at', '>=', \$filters['date_from']);
        }
        if (!empty(\$filters['date_to'])) {
            \$query->whereDate('created_at', '<=', \$filters['date_to']);
        }

        return \$query;
    }
PHP;

        // Find the last closing brace of the class
        $lastBracePos = strrpos($content, '}');
        if ($lastBracePos === false) {
            $this->warn('Could not find class closing brace in model.');

            return;
        }

        // Insert the search scope before the last closing brace
        $content = substr_replace($content, $searchScope."\n", $lastBracePos, 0);

        $this->files->put($modelPath, $content);
        $this->info('Search scope added to model: '.$modelPath);
    }
}
