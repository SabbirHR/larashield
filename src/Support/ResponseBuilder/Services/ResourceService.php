<?php

namespace Larashield\Support\ResponseBuilder\Services;

use Illuminate\Support\Facades\Schema;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Larashield\Support\ResponseBuilder\Constants\ApiCodes;
use Larashield\Support\ResponseBuilder\Traits\ResponseHelperTrait;
use Larashield\Support\ResponseBuilder\Traits\FuzzySearchTrait;
use Larashield\Support\ResponseBuilder\Contracts\ResourceServiceInterface;

class ResourceService implements ResourceServiceInterface
{
    use ResponseHelperTrait, FuzzySearchTrait;

    protected $request;
    protected $model;
    protected $table_name;

    // For fluent setters
    protected ?int $customResponseCode = null;
    protected ?string $customMessage = null;

    /**
     * Fluent setter: set request & model
     */
    public function setValue($request, $model): self
    {
        $this->request = $request;
        $this->model = $model;
        $this->table_name = $model->getTable();
        return $this;
    }

    /**
     * Fluent setter: set custom message
     */
    public function message(string $message): self
    {
        $this->customMessage = $message;
        return $this;
    }

    /**
     * Fluent setter: set custom HTTP response code
     */
    public function responseCode(int $code): self
    {
        $this->customResponseCode = $code;
        return $this;
    }

    /**
     * Index method - supports parameters OR fluent properties
     */
    public function index($message = null, $object = null)
    {
        $columns = Schema::getColumnListing($this->table_name);

        $query = QueryBuilder::for($object ?? $this->model::class)
            ->select("{$this->table_name}.*")
            ->allowedFields($this->model->allowedFields ?? $columns)
            ->allowedFilters($this->model->allowedFilters ?? $columns)
            ->allowedSorts($this->model->allowedSorts ?? $columns)
            ->allowedIncludes($this->model->allowedIncludes ?? []);

        if ($this->request->filled('search')) {
            $query = $this->applyFuzzySearch($query, $this->request->input('search'));
        }

        // Apply date range filter dynamically and today 
        [$from, $to, $col] = [$this->request->input('from_date'), $this->request->input('to_date'), $this->request->input('date_column', 'created_at')];
        $validCol = Schema::hasColumn($this->table_name, $col) ? $col : 'created_at';
        $query->when(
            $from || $to,
            fn($q) => $q->when($from, fn($q) => $q->whereDate($validCol, '>=', $from))->when($to, fn($q) => $q->whereDate($validCol, '<=', $to))
        );
        
        // ✅ Exact filters optimized for big data  and apply any model this way "public $exactFilters = ['approval_status'];"
        if (!empty($this->model->exactFilters) && $filters = array_filter(array_map(fn($f) => $this->request->filled("filter.$f") ? [$f => $this->request->input("filter.$f")] : null, $this->model->exactFilters))) {
            $query->where(array_merge(...$filters));
        }

        $perPage = $this->request->per_page == -1
            ? $this->model->count()
            : ($this->request->per_page ?? 10);

        $data = $query->paginate($perPage);

        return $this->successResponse(
            $data,
            ApiCodes::OK,
            $message ?? $this->customMessage ?? ucfirst($this->table_name) . ' list retrieved successfully'
        );
    }

    /**
     * Store method - supports parameters OR fluent properties
     */
    public function store(array $data = [], $message = null, $moreData = null)
    {
        $record = $moreData ?? $this->model::create($data ?: $this->request->toArray());

        return $this->successResponse(
            $record,
            ApiCodes::CREATED,
            $message ?? $this->customMessage ?? ucfirst($this->table_name) . ' stored successfully',
            $this->customResponseCode ?? HttpResponse::HTTP_CREATED
        );
    }

    /**
     * Show method - supports parameters OR fluent properties
     */
    public function show($message = null, $data = null)
    {
        return $this->successResponse(
            $data,
            ApiCodes::OK,
            $message ?? $this->customMessage ?? ucfirst($this->table_name) . ' item retrieved successfully',
            $this->customResponseCode ?? HttpResponse::HTTP_OK
        );
    }

    /**
     * Update method - supports parameters OR fluent properties
     */
    public function update(array $requestData = [], $data = null, $message = null, $moreData = null)
    {
        $data->update($moreData ?? ($requestData ?: $this->request->toArray()));
        return $this->successResponse(
            $data->fresh(),
            ApiCodes::OK,
            $message ?? $this->customMessage ?? ucfirst($this->table_name) . ' updated successfully',
            $this->customResponseCode ?? HttpResponse::HTTP_OK
        );
    }

    /**
     * Destroy method - supports parameters OR fluent properties
     */
    public function destroy($data = null, $message = null)
    {
        $data?->delete();

        return $this->successResponse(
            null,
            ApiCodes::OK,
            $message ?? $this->customMessage ?? ucfirst($this->table_name) . ' deleted successfully',
            $this->customResponseCode ?? HttpResponse::HTTP_OK
        );
    }

    // Optional placeholders if you want to implement these later
    public function create() {}
    public function edit() {}
}
