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
            <div class="mb-6 flex flex-col items-start justify-between sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Accounting</h1>
                    <p class="mt-1 text-sm text-gray-600">Manage your payments and financial transactions</p>
                </div>

                <div class="mt-4 flex space-x-3 sm:mt-0">
                    <a
                        href="/payments/create"
                        type="button"
                        class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                    >
                        <i class="fas fa-plus-circle mr-2"></i>
                        New Payment
                    </a>
                    <button
                        type="button"
                        class="focus:ring-primary-red inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition duration-300 hover:bg-gray-50 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                    >
                        <i class="fas fa-file-export mr-2"></i>
                        Export Report
                    </button>
                </div>
            </div>

            <!-- Date Range Selector -->
            <div class="mb-6 rounded-lg bg-white p-4 shadow">
                <div class="flex flex-col items-start space-y-4 sm:flex-row sm:items-center sm:space-y-0">
                    <div class="flex-1">
                        <!-- <h3 class="mb-1 text-sm font-medium text-gray-700">Select Date Range</h3> -->
                        <div class="flex space-x-4">
                            <div class="relative flex-1">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <i class="fas fa-calendar-alt text-gray-400"></i>
                                </div>
                                <input
                                    type="text"
                                    id="startDate"
                                    placeholder="Start Date"
                                    class="focus:ring-primary-red focus:border-primary-red block w-full rounded-md border border-gray-300 py-2 pr-3 pl-10 transition duration-150"
                                />
                            </div>
                            <div class="relative flex-1">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <i class="fas fa-calendar-alt text-gray-400"></i>
                                </div>
                                <input
                                    type="text"
                                    id="endDate"
                                    placeholder="End Date"
                                    class="focus:ring-primary-red focus:border-primary-red block w-full rounded-md border border-gray-300 py-2 pr-3 pl-10 transition duration-150"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 ms-4">
                        <button
                            type="button"
                            class="focus:ring-primary-red inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition duration-300 hover:bg-gray-50 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                        >
                            <i class="fas fa-filter mr-2"></i>
                            Filter
                        </button>
                        <button
                            type="button"
                            class="focus:ring-primary-red inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition duration-300 hover:bg-gray-50 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                        >
                            <i class="fas fa-redo-alt mr-2"></i>
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- Payment Logs Table -->
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">
                                    Contract No.
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Client</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Amount</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <!-- Payment 1 -->
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">2023-06-15</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">CON-2023-001</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 flex-shrink-0 rounded-full bg-gray-200">
                                            <img class="h-8 w-8 rounded-full" src="https://picsum.photos/seed/client1/100/100.jpg" alt="Client" />
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-900">John Smith</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">₽ 1,500.00</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="inline-flex rounded-full bg-green-100 px-2 text-xs leading-5 font-semibold text-green-800">
                                            Paid
                                        </span>
                                        <label class="relative ml-2 inline-flex cursor-pointer items-center">
                                            <input type="checkbox" value="" class="peer sr-only" checked />
                                            <div
                                                class="peer peer-checked:bg-primary-red h-5 w-9 rounded-full bg-gray-200 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-4 after:w-4 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
                                            ></div>
                                        </label>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>

                            <!-- Payment 2 -->
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">2023-06-10</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">CON-2023-002</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 flex-shrink-0 rounded-full bg-gray-200">
                                            <img class="h-8 w-8 rounded-full" src="https://picsum.photos/seed/client2/100/100.jpg" alt="Client" />
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-900">Jane Doe</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">₽ 2,800.00</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="inline-flex rounded-full bg-red-100 px-2 text-xs leading-5 font-semibold text-red-800">
                                            Unpaid
                                        </span>
                                        <label class="relative ml-2 inline-flex cursor-pointer items-center">
                                            <input type="checkbox" value="" class="peer sr-only" />
                                            <div
                                                class="peer peer-checked:bg-primary-red h-5 w-9 rounded-full bg-gray-200 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-4 after:w-4 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
                                            ></div>
                                        </label>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>

                            <!-- Payment 3 -->
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">2023-06-05</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">CON-2023-003</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 flex-shrink-0 rounded-full bg-gray-200">
                                            <img class="h-8 w-8 rounded-full" src="https://picsum.photos/seed/client3/100/100.jpg" alt="Client" />
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-900">Acme Corp</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">₽ 5,000.00</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="inline-flex rounded-full bg-green-100 px-2 text-xs leading-5 font-semibold text-green-800">
                                            Paid
                                        </span>
                                        <label class="relative ml-2 inline-flex cursor-pointer items-center">
                                            <input type="checkbox" value="" class="peer sr-only" checked />
                                            <div
                                                class="peer peer-checked:bg-primary-red h-5 w-9 rounded-full bg-gray-200 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-4 after:w-4 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
                                            ></div>
                                        </label>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>

                            <!-- Payment 4 -->
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">2023-06-01</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">CON-2023-004</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 flex-shrink-0 rounded-full bg-gray-200">
                                            <img class="h-8 w-8 rounded-full" src="https://picsum.photos/seed/client4/100/100.jpg" alt="Client" />
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-900">Nissan NV200</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">₽ 3,200.00</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="inline-flex rounded-full bg-yellow-100 px-2 text-xs leading-5 font-semibold text-yellow-800">
                                            Pending
                                        </span>
                                        <label class="relative ml-2 inline-flex cursor-pointer items-center">
                                            <input type="checkbox" value="" class="sr-only" />
                                            <div
                                                class="peer peer-checked:bg-primary-red h-5 w-9 rounded-full bg-gray-200 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-4 after:w-4 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
                                            ></div>
                                        </label>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <button class="text-primary-red hover:text-primary-dark">View Details</button>
                                </td>
                            </tr>

                            <!-- Payment 5 -->
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">2023-05-28</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">CON-2023-005</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 flex-shrink-0 rounded-full bg-gray-200">
                                            <img class="h-8 w-8 rounded-full" src="https://picsum.photos/seed/client5/100/100.jpg" alt="Client" />
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-900">Toyota Hilux</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">₽ 4,500.00</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="inline-flex rounded-full bg-red-100 px-2 text-xs leading-5 font-semibold text-red-800">
                                            Unpaid
                                        </span>
                                        <label class="relative ml-2 inline-flex cursor-pointer items-center">
                                            <input type="checkbox" value="" class="sr-only" />
                                            <div
                                                class="peer peer-checked:bg-primary-red h-5 w-9 rounded-full bg-gray-200 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-4 after:w-4 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white"
                                            ></div>
                                        </label>
                                    </div>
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
                            <span class="font-medium">24</span> results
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
