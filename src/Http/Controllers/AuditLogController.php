<?php

namespace Larashield\Http\Controllers;

use Larashield\Http\Controllers\Controller;
use OwenIt\Auditing\Models\Audit;
use Illuminate\Http\Request;
use Larashield\Support\ResponseBuilder\Services\ResourceService;
use Larashield\Support\ResponseBuilder\Traits\ResponseHelperTrait;
use Larashield\Support\ResponseBuilder\Facades\ResponseBuilder;

class AuditLogController extends Controller
{
    use ResponseHelperTrait;

    protected $resourceService;

    public function __construct(ResourceService $resourceService)
    {
        $this->middleware('permission:read_audit_log'); // Adjust permission as needed
        $this->resourceService = $resourceService;
        $this->resourceService->setValue(request(), new Audit);
    }

    /**
     * List all audit logs with optional filtering
     */
    public function index()
    {
        return $this->resourceService->index();
    }
}
