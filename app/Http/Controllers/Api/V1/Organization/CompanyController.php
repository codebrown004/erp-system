<?php

namespace App\Http\Controllers\Api\V1\Organization;

use App\Data\Organization\CompanyData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\StoreCompanyRequest;
use App\Http\Resources\Organization\CompanyResource;
use App\Models\Organization\Company;
use App\Services\Organization\OrganizationOnboardingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class CompanyController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Company::class);

        $companies = Company::query()
            ->withCount(['branches', 'departments', 'warehouses'])
            ->latest()
            ->cursorPaginate(25);

        return CompanyResource::collection($companies);
    }

    public function store(
        StoreCompanyRequest $request,
        OrganizationOnboardingService $onboardingService,
    ): JsonResponse {
        $company = $onboardingService->onboardCompany(
            CompanyData::fromArray($request->validated()),
            $request->user(),
        );

        return CompanyResource::make($company->loadCount(['branches', 'departments', 'warehouses']))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Company $company): CompanyResource
    {
        $this->authorize('view', $company);

        return CompanyResource::make($company->loadCount(['branches', 'departments', 'warehouses']));
    }
}
