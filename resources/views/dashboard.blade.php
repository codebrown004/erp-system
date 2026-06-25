<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-teal-700">Command center</p>
                <h1 class="text-2xl font-semibold text-slate-950">ERP dashboard</h1>
            </div>
            <a href="{{ route('organization.index') }}" wire:navigate class="inline-flex min-h-11 items-center gap-2 rounded-md bg-slate-950 px-4 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2">
                <i data-lucide="building-2" class="h-4 w-4" aria-hidden="true"></i>
                Organization
            </a>
        </div>
    </x-slot>

    @php
        $companyCount = \App\Models\Organization\Company::query()->count();
        $branchCount = \App\Models\Organization\Branch::query()->count();
        $departmentCount = \App\Models\Organization\Department::query()->count();
        $warehouseCount = \App\Models\Organization\Warehouse::query()->count();
        $activityCount = \Spatie\Activitylog\Models\Activity::query()->count();
        $pendingApprovals = 0;
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-4 px-4 sm:grid-cols-2 sm:px-0 xl:grid-cols-4">
                @foreach ([
                    ['label' => 'Companies', 'value' => $companyCount, 'icon' => 'building-2', 'tone' => 'teal'],
                    ['label' => 'Branches', 'value' => $branchCount, 'icon' => 'git-branch', 'tone' => 'sky'],
                    ['label' => 'Departments', 'value' => $departmentCount, 'icon' => 'network', 'tone' => 'indigo'],
                    ['label' => 'Warehouses', 'value' => $warehouseCount, 'icon' => 'warehouse', 'tone' => 'emerald'],
                ] as $metric)
                    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-600">{{ $metric['label'] }}</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-md bg-slate-100 text-slate-700">
                                <i data-lucide="{{ $metric['icon'] }}" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-semibold tabular-nums text-slate-950">{{ number_format($metric['value']) }}</p>
                    </section>
                @endforeach
            </div>

            <div class="mt-6 grid gap-6 px-4 sm:px-0 lg:grid-cols-[minmax(0,1.3fr)_minmax(320px,0.7fr)]">
                <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-base font-semibold text-slate-950">Operational pulse</h2>
                            <p class="mt-1 text-sm text-slate-600">A first dashboard layer for the modules requested in the master prompt.</p>
                        </div>
                        <span class="rounded-md bg-teal-50 px-2 py-1 text-xs font-medium text-teal-700 ring-1 ring-teal-200">Live foundation</span>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-3">
                        <div class="rounded-lg border border-slate-200 p-4">
                            <div class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <i data-lucide="check-check" class="h-4 w-4 text-emerald-600" aria-hidden="true"></i>
                                Pending approvals
                            </div>
                            <p class="mt-3 text-2xl font-semibold tabular-nums text-slate-950">{{ $pendingApprovals }}</p>
                            <p class="mt-1 text-xs text-slate-500">Workflow engine placeholder is intentionally data-backed later.</p>
                        </div>
                        <div class="rounded-lg border border-slate-200 p-4">
                            <div class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <i data-lucide="activity" class="h-4 w-4 text-sky-600" aria-hidden="true"></i>
                                Audit events
                            </div>
                            <p class="mt-3 text-2xl font-semibold tabular-nums text-slate-950">{{ number_format($activityCount) }}</p>
                            <p class="mt-1 text-xs text-slate-500">Spatie Activity Log is wired for company onboarding.</p>
                        </div>
                        <div class="rounded-lg border border-slate-200 p-4">
                            <div class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <i data-lucide="shield-check" class="h-4 w-4 text-indigo-600" aria-hidden="true"></i>
                                RBAC profile
                            </div>
                            <p class="mt-3 text-2xl font-semibold text-slate-950">Active</p>
                            <p class="mt-1 text-xs text-slate-500">Permission-gated web and API routes are enabled.</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-base font-semibold text-slate-950">Recent activity</h2>
                    <div class="mt-4 space-y-4">
                        @forelse (\Spatie\Activitylog\Models\Activity::query()->latest()->limit(5)->get() as $activity)
                            <div class="flex gap-3">
                                <span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-slate-100 text-slate-600">
                                    <i data-lucide="history" class="h-4 w-4" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <p class="text-sm font-medium text-slate-900">{{ $activity->description }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $activity->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-lg border border-dashed border-slate-300 p-6 text-center">
                                <i data-lucide="history" class="mx-auto h-6 w-6 text-slate-400" aria-hidden="true"></i>
                                <p class="mt-2 text-sm font-medium text-slate-900">No activity yet</p>
                                <p class="mt-1 text-sm text-slate-600">Seed or onboard a company to create the first audit trail entry.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
