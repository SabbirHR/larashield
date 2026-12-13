<?php

namespace Larashield\Support\ResponseBuilder\Http\Controllers;

use Illuminate\Http\Request;
use Larashield\Support\ResponseBuilder\Services\ResourceService;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class ResourceController
{
    protected $resourceService;

    // public function __construct(ResourceService $resourceService, Request $request)
    // {
    //     $this->middleware('permission:read_admin_service', ['only' => ['index', 'show']]);
    //     $this->middleware('permission:create_admin_service', ['only' => ['store']]);
    //     $this->middleware('permission:update_admin_service', ['only' => ['update']]);
    //     $this->middleware('permission:delete_admin_service', ['only' => ['destroy']]);

    //     $this->authorizeResource(AdminService::class, 'admin_service');

    //     $this->resourceService = $resourceService;
    //     $this->resourceService->setValue($request, new AdminService);
    // }

    // public function index()
    // {
    //     // ✅ Fluent style
    //     return $this->resourceService
    //         ->message('Admin services fetched successfully')
    //         ->responseCode(HttpResponse::HTTP_OK)
    //         ->index();
    //     // return 44;
    //     return $this->resourceService->index('Admin services fetched successfully controller');
    // }

    // public function store(AdminServiceRequest $request)
    // {
    //     // ✅ Fluent style
    //     return $this->resourceService
    //         ->message('Admin service stored successfully')
    //         ->responseCode(HttpResponse::HTTP_CREATED)
    //         ->store($request->validated());
    //     return $this->resourceService->store($request->validated(), 'Admin service stored successfully controller');
    // }

    // public function show(AdminService $admin_service)
    // {
    //     // ✅ Fluent style
    //     return $this->resourceService
    //         ->message('Admin service details loaded')
    //         ->responseCode(HttpResponse::HTTP_OK)
    //         ->show(null, $admin_service);
    //     return $this->resourceService->show('Admin service details loaded controller', $admin_service);
    // }

    // public function update(AdminServiceRequest $request, AdminService $admin_service)
    // {
    //     // ✅ Fluent style
    //     return $this->resourceService
    //         ->message('Admin service updated successfully')
    //         ->responseCode(HttpResponse::HTTP_OK)
    //         ->update(
    //             $request->validated(),
    //             $admin_service,
    //             null,
    //             ['is_active' => 1] // 👈 This is `moreData`
    //         );
    //     return $this->resourceService
    //         ->message('Admin service updated successfully')
    //         ->responseCode(HttpResponse::HTTP_OK)
    //         ->update($request->validated(), $admin_service);
    //     return $this->resourceService->update($request->validated(), $admin_service, 'Admin service updated successfully controller');
    // }

    // public function destroy(AdminService $admin_service)
    // {
    //     // ✅ Fluent style
    //     return $this->resourceService
    //         ->message('Admin service deleted successfully')
    //         ->responseCode(HttpResponse::HTTP_OK)
    //         ->destroy($admin_service);
    //     return $this->resourceService->destroy($admin_service, 'Admin service deleted successfully controller');
    // }

    // Other CRUD methods can be added here (show, store, update, destroy)
}
