<?php

namespace Larashield\Http\Controllers;

use Illuminate\Http\Request;
use Larashield\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Larashield\Models\PermissionGroup;
use Larashield\Services\PermissionService;
use Larashield\Support\ResponseBuilder\Constants\ApiCodes;
use Larashield\Support\ResponseBuilder\Services\ResourceService;
use Larashield\Support\ResponseBuilder\Traits\ResponseHelperTrait;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    use ResponseHelperTrait, AuthorizesRequests;

    protected $resourceService;
    protected $permissionService;

    public function __construct(ResourceService $resourceService, PermissionService $permissionService, Request $request)
    {
        $this->middleware('permission:read_permission', ['only' => ['index', 'show']]);
        $this->middleware('permission:create_permission', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_permission', ['only' => ['update']]);
        $this->middleware('permission:delete_permission', ['only' => ['destroy']]);
        // $this->authorizeResource(PermissionGroup::class, 'permission_group');
        $this->resourceService = $resourceService;
        $this->permissionService = $permissionService;
        $this->resourceService->setValue($request, new PermissionGroup);
    }

    /**
     * List Permission Groups
     */
    public function index()
    {
        $this->authorize('viewAny', PermissionGroup::class);
        return $this->resourceService->index();
    }

    /**
     * Create Permission Group + CRUD Permissions
     */
    public function store(Request $request)
    {
        $this->authorize('create', PermissionGroup::class);
        $request->validate(['name' => 'required|unique:permission_groups']);

        $this->permissionService->createPermissionGroup($request->name);
        // Give all permissions to superadmin role
        Role::firstWhere('name', 'superadmin')->givePermissionTo(Permission::all());

        return $this->successResponse(null, ApiCodes::OK, 'Permission stored successfully');
    }

    /**
     * Show Permission Group with relations
     */
    public function show($id)
    {
        $permissionGroup =  PermissionGroup::with(['permissions:id,name', 'permission_group_has_permission'])->findOrFail($id);
         $this->authorize('view', $permissionGroup);
        return $this->resourceService->show(null, $permissionGroup);
    }

    /**
     * Delete Permission Group and its permissions
     */
    public function destroy($id)
    {
        $permissionGroup = PermissionGroup::findOrFail($id);
        $this->authorize('delete', $permissionGroup);
        $this->permissionService->deletePermissionGroup($permissionGroup->id);
        return $this->successResponse(null, ApiCodes::OK, 'Permission deleted successfully');
    }
}
