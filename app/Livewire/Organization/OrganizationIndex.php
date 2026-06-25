<?php

namespace App\Livewire\Organization;

use App\Data\Organization\CompanyData;
use App\Models\Organization\Branch;
use App\Models\Organization\Company;
use App\Models\Organization\Department;
use App\Models\Organization\Warehouse;
use App\Services\Organization\OrganizationOnboardingService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class OrganizationIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public array $form = [
        'code' => '',
        'name' => '',
        'legal_name' => '',
        'registration_number' => '',
        'tax_number' => '',
        'base_currency' => 'PHP',
        'timezone' => 'Asia/Manila',
        'locale' => 'en',
        'status' => 'active',
        'address_line_1' => '',
        'address_line_2' => '',
        'city' => '',
        'state' => '',
        'postal_code' => '',
        'country' => 'Philippines',
    ];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function save(OrganizationOnboardingService $onboardingService): void
    {
        Gate::authorize('create', Company::class);

        $validated = $this->validate()['form'];

        $onboardingService->onboardCompany(
            CompanyData::fromArray($validated),
            auth()->user(),
        );

        $this->resetForm();
        $this->dispatch('company-created');
    }

    public function toggleStatus(string $companyId): void
    {
        $company = Company::query()->findOrFail($companyId);

        Gate::authorize('update', $company);

        $company->update([
            'status' => $company->status === 'active' ? 'inactive' : 'active',
        ]);
    }

    public function render(): View
    {
        Gate::authorize('viewAny', Company::class);

        $companies = Company::query()
            ->withCount(['branches', 'departments', 'warehouses'])
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($query): void {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('code', 'like', '%'.$this->search.'%')
                        ->orWhere('city', 'like', '%'.$this->search.'%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.organization.index', [
            'companies' => $companies,
            'stats' => [
                'companies' => Company::query()->count(),
                'branches' => Branch::query()->count(),
                'departments' => Department::query()->count(),
                'warehouses' => Warehouse::query()->count(),
            ],
        ]);
    }

    protected function rules(): array
    {
        return [
            'form.code' => [
                'required',
                'string',
                'max:20',
                'alpha_dash',
                Rule::unique('companies', 'code')->whereNull('deleted_at'),
            ],
            'form.name' => ['required', 'string', 'max:160'],
            'form.legal_name' => ['nullable', 'string', 'max:200'],
            'form.registration_number' => ['nullable', 'string', 'max:80'],
            'form.tax_number' => ['nullable', 'string', 'max:80'],
            'form.base_currency' => ['required', 'string', 'size:3'],
            'form.timezone' => ['required', 'timezone'],
            'form.locale' => ['required', 'string', 'max:12'],
            'form.status' => ['required', Rule::in(['active', 'inactive'])],
            'form.address_line_1' => ['nullable', 'string', 'max:180'],
            'form.address_line_2' => ['nullable', 'string', 'max:180'],
            'form.city' => ['nullable', 'string', 'max:120'],
            'form.state' => ['nullable', 'string', 'max:120'],
            'form.postal_code' => ['nullable', 'string', 'max:40'],
            'form.country' => ['nullable', 'string', 'max:120'],
        ];
    }

    private function resetForm(): void
    {
        $this->form = [
            'code' => '',
            'name' => '',
            'legal_name' => '',
            'registration_number' => '',
            'tax_number' => '',
            'base_currency' => 'PHP',
            'timezone' => 'Asia/Manila',
            'locale' => 'en',
            'status' => 'active',
            'address_line_1' => '',
            'address_line_2' => '',
            'city' => '',
            'state' => '',
            'postal_code' => '',
            'country' => 'Philippines',
        ];
    }
}
