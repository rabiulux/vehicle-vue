<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
// import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

const breadcrumbs = [
    {
        title: 'Contracts',
        href: '/contracts',
    },
];
</script>

<template>
    <Head title="Contracts" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Search Section -->
            <div class="mb-6 rounded-lg bg-white p-4 shadow">
                <div class="flex flex-col items-start space-y-4 sm:flex-row sm:items-center sm:space-y-0">
                    <div class="w-full flex-1 sm:w-auto">
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                            <input
                                type="text"
                                id="searchDriver"
                                placeholder="Search by phone or email..."
                                class="focus:ring-primary-red focus:border-primary-red block w-full rounded-md border border-gray-300 py-2 pr-3 pl-10 transition duration-150"
                            />
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <button
                            type="button"
                            id="searchButton"
                            class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                        >
                            <i class="fas fa-search mr-2"></i>
                            Search
                        </button>
                        <button
                            type="button"
                            id="resetButton"
                            class="focus:ring-primary-red inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition duration-300 hover:bg-gray-50 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                        >
                            <i class="fas fa-redo-alt mr-2"></i>
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- Driver Profile Card -->
            <div class="mb-6 overflow-hidden rounded-lg bg-white shadow">
                <div class="p-6">
                    <div class="flex flex-col items-start sm:flex-row sm:items-center">
                        <div class="flex-shrink-0">
                            <img class="h-24 w-24 rounded-full" src="https://picsum.photos/seed/driver1/200/200.jpg" alt="Driver Profile" />
                        </div>
                        <div class="mt-4 sm:mt-0 sm:ml-6">
                            <h2 class="text-2xl font-bold text-gray-900">Ahmedov Rasul</h2>
                            <div class="mt-1 flex items-center text-sm text-gray-500">
                                <i class="fas fa-id-card mr-1"></i>
                                <span>Driver ID: DRV-1024</span>
                            </div>
                            <div class="mt-1 flex items-center text-sm text-gray-500">
                                <i class="fas fa-phone mr-1"></i>
                                <span>+996 555 12-34-56</span>
                            </div>
                            <div class="mt-1 flex items-center text-sm text-gray-500">
                                <i class="fas fa-envelope mr-1"></i>
                                <span>rasul.ahmedov@example.com</span>
                            </div>
                            <div class="mt-1 flex items-center text-sm text-gray-500">
                                <i class="fas fa-car mr-1"></i>
                                <span>Licensed since: 2018</span>
                            </div>
                        </div>
                        <div class="mt-4 ml-auto sm:mt-0">
                            <button
                                type="button"
                                class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                            >
                                <i class="fas fa-edit mr-2"></i>
                                Edit Profile
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Driver Stats -->
                <div class="border-t border-gray-200 px-6 py-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="rounded-lg bg-gray-50 p-4">
                            <div class="flex items-center">
                                <div class="bg-primary-red flex-shrink-0 rounded-md p-3">
                                    <i class="fas fa-car text-white"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-500">Total Rentals</div>
                                    <div class="text-xl font-bold text-gray-900">42</div>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 rounded-md bg-green-500 p-3">
                                    <i class="fas fa-star text-white"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-500">Rating</div>
                                    <div class="text-xl font-bold text-gray-900">4.8/5.0</div>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 rounded-md bg-yellow-500 p-3">
                                    <i class="fas fa-exclamation-triangle text-white"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-500">Issues</div>
                                    <div class="text-xl font-bold text-gray-900">2</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Driver Tabs -->
            <div class="mb-6">
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <a href="#" class="border-primary-red text-primary-red border-b-2 px-1 py-4 text-sm font-medium whitespace-nowrap">
                            Issues History
                        </a>
                        <a
                            href="#"
                            class="border-b-2 border-transparent px-1 py-4 text-sm font-medium whitespace-nowrap text-gray-500 hover:border-gray-300 hover:text-gray-700"
                        >
                            Past Contracts
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Issues History Tab -->
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Issues History</h3>
                    <p class="mt-1 text-sm text-gray-500">List of all issues reported with this driver</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Contract</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Vehicle</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Issue Type</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <!-- Issue 1 -->
                            <tr>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-06-10</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">CON-2023-001</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Toyota Camry</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Minor Damage</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-full bg-yellow-100 px-2 text-xs leading-5 font-semibold text-yellow-800">
                                        Resolved
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-500">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>

                            <!-- Issue 2 -->
                            <tr>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-05-22</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">CON-2023-004</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Nissan NV200</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Late Return</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-full bg-red-100 px-2 text-xs leading-5 font-semibold text-red-800">
                                        Unresolved
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-500">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Past Contracts Tab (Hidden by default) -->
            <div class="hidden overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Past Contracts</h3>
                    <p class="mt-1 text-sm text-gray-500">List of all contracts completed by this driver</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">
                                    Contract No.
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Vehicle</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Start Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">End Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Amount</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <!-- Contract 1 -->
                            <tr>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">CON-2023-001</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Toyota Camry</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-06-15</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-06-20</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">₽ 1,500.00</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-500">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>

                            <!-- Contract 2 -->
                            <tr>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">CON-2023-004</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">Nissan NV200</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-05-01</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">2023-05-15</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">₽ 3,200.00</td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-500">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped></style>
