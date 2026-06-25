<div class="min-h-screen bg-slate-50">
    <div class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-6 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <div>
                <p class="text-sm font-medium text-teal-700">Organization</p>
                <h1 class="mt-1 text-2xl font-semibold text-slate-950">Enterprise structure</h1>
                <p class="mt-2 max-w-3xl text-sm text-slate-600">Manage companies, branches, cost centers, departments, warehouses, and location roots for every downstream ERP workflow.</p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex min-h-11 items-center gap-2 rounded-md border border-slate-300 bg-white px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2">
                    <i data-lucide="layout-dashboard" class="h-4 w-4" aria-hidden="true"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Companies', 'value' => $stats['companies'], 'icon' => 'building-2'],
                ['label' => 'Branches', 'value' => $stats['branches'], 'icon' => 'git-branch'],
                ['label' => 'Departments', 'value' => $stats['departments'], 'icon' => 'network'],
                ['label' => 'Warehouses', 'value' => $stats['warehouses'], 'icon' => 'warehouse'],
            ] as $stat)
                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-600">{{ $stat['label'] }}</span>
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-teal-50 text-teal-700">
                            <i data-lucide="{{ $stat['icon'] }}" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-semibold tabular-nums text-slate-950">{{ number_format($stat['value']) }}</p>
                </section>
            @endforeach
        </div>

        <div class="mt-8 grid gap-6 xl:grid-cols-[minmax(0,1fr)_420px]">
            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-4 border-b border-slate-200 p-5 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-950">Company registry</h2>
                        <p class="mt-1 text-sm text-slate-600">Cursor-ready API data model with server-side search in the UI.</p>
                    </div>

                    <label class="relative block min-w-64">
                        <span class="sr-only">Search companies</span>
                        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                        <input
                            wire:model.live.debounce.300ms="search"
                            type="search"
                            class="h-11 w-full rounded-md border-slate-300 pl-10 text-sm text-slate-900 shadow-sm focus:border-teal-600 focus:ring-teal-600"
                            placeholder="Search code, name, or city"
                        >
                    </label>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Company</th>
                                <th class="px-5 py-3">Currency</th>
                                <th class="px-5 py-3">Structure</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($companies as $company)
                                <tr wire:key="company-{{ $company->id }}">
                                    <td class="px-5 py-4">
                                        <div class="font-medium text-slate-950">{{ $company->name }}</div>
                                        <div class="mt-1 text-xs text-slate-500">{{ $company->code }} @if($company->city) · {{ $company->city }} @endif</div>
                                    </td>
                                    <td class="px-5 py-4 font-medium tabular-nums text-slate-700">{{ $company->base_currency }}</td>
                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $company->branches_count }} branches · {{ $company->departments_count }} departments · {{ $company->warehouses_count }} warehouses
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-md px-2 py-1 text-xs font-medium {{ $company->status === 'active' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200' }}">
                                            {{ ucfirst($company->status) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button
                                            wire:click="toggleStatus('{{ $company->id }}')"
                                            type="button"
                                            class="inline-flex min-h-11 items-center gap-2 rounded-md border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2"
                                        >
                                            <i data-lucide="power" class="h-4 w-4" aria-hidden="true"></i>
                                            Toggle
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-md bg-slate-100 text-slate-500">
                                            <i data-lucide="building-2" class="h-6 w-6" aria-hidden="true"></i>
                                        </div>
                                        <p class="mt-3 font-medium text-slate-950">No companies found</p>
                                        <p class="mt-1 text-sm text-slate-600">Create the first company to unlock branches, departments, warehouses, and downstream ERP modules.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $companies->links() }}
                </div>
            </section>

            <aside class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-950">Onboard company</h2>
                        <p class="mt-1 text-sm text-slate-600">Creates a head office, starter cost center, departments, warehouse, and receiving location.</p>
                    </div>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-md bg-slate-950 text-white">
                        <i data-lucide="plus" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                </div>

                <form wire:submit="save" class="mt-6 space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="company-code" class="text-sm font-medium text-slate-700">Code</label>
                            <input id="company-code" wire:model="form.code" type="text" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm uppercase shadow-sm focus:border-teal-600 focus:ring-teal-600">
                            @error('form.code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="base-currency" class="text-sm font-medium text-slate-700">Currency</label>
                            <input id="base-currency" wire:model="form.base_currency" type="text" maxlength="3" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm uppercase shadow-sm focus:border-teal-600 focus:ring-teal-600">
                            @error('form.base_currency') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="company-name" class="text-sm font-medium text-slate-700">Company name</label>
                        <input id="company-name" wire:model="form.name" type="text" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                        @error('form.name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="legal-name" class="text-sm font-medium text-slate-700">Legal name</label>
                        <input id="legal-name" wire:model="form.legal_name" type="text" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                        @error('form.legal_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="registration-number" class="text-sm font-medium text-slate-700">Registration no.</label>
                            <input id="registration-number" wire:model="form.registration_number" type="text" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                        </div>
                        <div>
                            <label for="tax-number" class="text-sm font-medium text-slate-700">Tax no.</label>
                            <input id="tax-number" wire:model="form.tax_number" type="text" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                        </div>
                    </div>

                    <div>
                        <label for="address-line-1" class="text-sm font-medium text-slate-700">Address</label>
                        <input id="address-line-1" wire:model="form.address_line_1" type="text" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="city" class="text-sm font-medium text-slate-700">City</label>
                            <input id="city" wire:model="form.city" type="text" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                        </div>
                        <div>
                            <label for="country" class="text-sm font-medium text-slate-700">Country</label>
                            <input id="country" wire:model="form.country" type="text" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="timezone" class="text-sm font-medium text-slate-700">Timezone</label>
                            <input id="timezone" wire:model="form.timezone" type="text" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                            @error('form.timezone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="locale" class="text-sm font-medium text-slate-700">Locale</label>
                            <input id="locale" wire:model="form.locale" type="text" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">
                        </div>
                    </div>

                    <div class="rounded-md bg-teal-50 px-3 py-2 text-sm font-medium text-teal-800" x-data="{ show: false }" x-on:company-created.window="show = true; setTimeout(() => show = false, 4000)" x-show="show" x-cloak>
                        Company onboarded with starter operating structure.
                    </div>

                    <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-md bg-slate-950 px-4 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" wire:loading.attr="disabled">
                        <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
                        <span wire:loading.remove>Save organization</span>
                        <span wire:loading>Saving...</span>
                    </button>
                </form>
            </aside>
        </div>
    </main>
</div>
