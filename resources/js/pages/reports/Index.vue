<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
// import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

const breadcrumbs = [
    {
        title: 'Reports',
        href: '/reports',
    },
];
</script>

<template>
    <Head title="Contracts" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="mb-6 flex flex-col items-start justify-between sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Reports</h1>
                    <p class="mt-1 text-sm text-gray-600">Generate and view business performance reports</p>
                </div>

                <div class="mt-4 flex space-x-3 sm:mt-0">
                    <button
                        type="button"
                        class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                    >
                        <i class="fas fa-download mr-2"></i>
                        Export Report
                    </button>
                    <button
                        type="button"
                        class="focus:ring-primary-red inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition duration-300 hover:bg-gray-50 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                    >
                        <i class="fas fa-print mr-2"></i>
                        Print
                    </button>
                </div>
            </div>

            <!-- Report Filters -->
            <div class="mb-6 rounded-lg bg-white p-4 shadow">
                <div class="flex flex-col items-start justify-between space-y-4 sm:flex-row sm:items-center sm:space-y-0">
                    <div class="w-full flex-1 sm:w-auto">
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                            </div>
                            <input
                                type="text"
                                id="dateRange"
                                placeholder="Select date range..."
                                class="focus:ring-primary-red focus:border-primary-red block w-full rounded-md border border-gray-300 py-2 pr-3 pl-10 transition duration-150"
                            />
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <select
                            id="reportType"
                            class="focus:ring-primary-red focus:border-primary-red block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm transition duration-150"
                        >
                            <option value="">All Report Types</option>
                            <option value="financial">Financial</option>
                            <option value="vehicle">Vehicle Performance</option>
                            <option value="contract">Contract Summary</option>
                            <option value="driver">Driver Performance</option>
                        </select>
                        <button
                            type="button"
                            id="filterButton"
                            class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                        >
                            <i class="fas fa-filter mr-2"></i>
                            Apply Filters
                        </button>
                    </div>
                </div>
            </div>

            <!-- Summary Statistics -->
            <div class="mb-6">
                <h2 class="mb-4 text-lg font-semibold text-gray-900">Summary</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- Total Revenue -->
                    <div class="rounded-lg bg-white p-4 shadow">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 rounded-md bg-green-100 p-3">
                                <i class="fas fa-money-bill-wave text-xl text-green-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Total Revenue</div>
                                <div class="text-xl font-bold text-gray-900">₽ 152,450</div>
                                <div class="mt-1 text-xs text-green-600"><i class="fas fa-arrow-up"></i> 12% from last month</div>
                            </div>
                        </div>
                    </div>

                    <!-- Active Contracts -->
                    <div class="rounded-lg bg-white p-4 shadow">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 rounded-md bg-blue-100 p-3">
                                <i class="fas fa-file-contract text-xl text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Active Contracts</div>
                                <div class="text-xl font-bold text-gray-900">24</div>
                                <div class="mt-1 text-xs text-green-600"><i class="fas fa-arrow-up"></i> 3 new this month</div>
                            </div>
                        </div>
                    </div>

                    <!-- Vehicles in Use -->
                    <div class="rounded-lg bg-white p-4 shadow">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 rounded-md bg-yellow-100 p-3">
                                <i class="fas fa-truck text-xl text-yellow-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Vehicles in Use</div>
                                <div class="text-xl font-bold text-gray-900">18</div>
                                <div class="mt-1 text-xs text-green-600"><i class="fas fa-arrow-up"></i> 2 more than last month</div>
                            </div>
                        </div>
                    </div>

                    <!-- Average Rental Duration -->
                    <div class="rounded-lg bg-white p-4 shadow">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 rounded-md bg-purple-100 p-3">
                                <i class="fas fa-clock text-xl text-purple-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Avg. Rental Duration</div>
                                <div class="text-xl font-bold text-gray-900">7.2 days</div>
                                <div class="mt-1 text-xs text-red-600"><i class="fas fa-arrow-down"></i> 0.5 days less than last month</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Revenue Chart -->
            <div class="mb-6 rounded-lg bg-white p-4 shadow">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Revenue Overview</h2>
                    <div class="flex space-x-2">
                        <button class="bg-primary-red rounded-full px-3 py-1 text-xs font-medium text-white">Monthly</button>
                        <button class="rounded-full bg-gray-200 px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-300">Quarterly</button>
                        <button class="rounded-full bg-gray-200 px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-300">Yearly</button>
                    </div>
                </div>
                <div class="h-64">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Report Data Table -->
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Detailed Report</h3>
                    <p class="mt-1 text-sm text-gray-500">Financial performance by contract</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">
                                    Contract No.
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Client</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Vehicle</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Start Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">End Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Amount</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <!-- Contract 1 -->
                            <tr>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">CON-2023-001</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">John Smith</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Toyota Camry</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-06-15</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-06-20</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">₽ 1,500.00</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-full bg-green-100 px-2 text-xs leading-5 font-semibold text-green-800">
                                        Paid
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>

                            <!-- Contract 2 -->
                            <tr>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">CON-2023-002</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Jane Doe</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Hyundai Santa Fe</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-06-10</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-06-25</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">₽ 2,800.00</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-full bg-red-100 px-2 text-xs leading-5 font-semibold text-red-800">
                                        Unpaid
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>

                            <!-- Contract 3 -->
                            <tr>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">CON-2023-003</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Acme Corp</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Mitsubishi L200</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-05-01</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-05-15</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">₽ 5,000.00</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-full bg-green-100 px-2 text-xs leading-5 font-semibold text-green-800">
                                        Paid
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>

                            <!-- Contract 4 -->
                            <tr>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">CON-2023-004</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Nissan NV200</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Nissan NV200</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-05-15</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-06-15</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">₽ 3,200.00</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-full bg-yellow-100 px-2 text-xs leading-5 font-semibold text-yellow-800">
                                        Pending
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>

                            <!-- Contract 5 -->
                            <tr>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">CON-2023-005</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Robert Johnson</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Toyota Hilux</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-05-20</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-06-10</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">₽ 4,500.00</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-full bg-red-100 px-2 text-xs leading-5 font-semibold text-red-800">
                                        Unpaid
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-6 flex items-center justify-between">
                <div class="flex flex-1 justify-between sm:hidden">
                    <a
                        href="#"
                        class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Previous
                    </a>
                    <a
                        href="#"
                        class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Next
                    </a>
                </div>
                <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing <span class="font-medium">1</span> to <span class="font-medium">5</span> of
                            <span class="font-medium">12</span> results
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                            <a
                                href="#"
                                class="relative inline-flex items-center rounded-l-md border border-gray-300 bg-white px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-50"
                            >
                                <span class="sr-only">Previous</span>
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <a
                                href="#"
                                aria-current="page"
                                class="bg-primary-red border-primary-red relative z-10 inline-flex items-center border px-4 py-2 text-sm font-medium text-white"
                            >
                                1
                            </a>
                            <a
                                href="#"
                                class="relative inline-flex items-center border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-500 hover:bg-gray-50"
                            >
                                2
                            </a>
                            <a
                                href="#"
                                class="relative inline-flex items-center border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-500 hover:bg-gray-50"
                            >
                                3
                            </a>
                            <span
                                class="relative inline-flex items-center border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700"
                            >
                                ...
                            </span>
                            <a
                                href="#"
                                class="relative inline-flex items-center border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-500 hover:bg-gray-50"
                            >
                                8
                            </a>
                            <a
                                href="#"
                                class="relative inline-flex items-center rounded-r-md border border-gray-300 bg-white px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-50"
                            >
                                <span class="sr-only">Next</span>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped></style>
