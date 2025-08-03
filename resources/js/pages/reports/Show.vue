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



    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Contract Details</h1>
        <p class="mt-1 text-sm text-gray-600">
            Comprehensive information about contract CON-2023-001
        </p>
    </div>

    <!-- Contract Info Card -->
    <div class="bg-white shadow-md rounded-xl overflow-hidden mb-6">
        <div class="p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row justify-between">
                <!-- Contract Info -->
                <div class="flex-1">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Contract Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Contract Number</p>
                            <p class="text-lg font-semibold text-gray-900">CON-2023-001</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Contract Type</p>
                            <p class="text-lg font-semibold text-gray-900">Short-term Rental</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Start Date</p>
                            <p class="text-lg font-semibold text-gray-900">June 15, 2023</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">End Date</p>
                            <p class="text-lg font-semibold text-gray-900">June 20, 2023</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Status</p>
                            <p class="text-lg font-semibold text-green-600">Active</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Created On</p>
                            <p class="text-lg font-semibold text-gray-900">June 10, 2023</p>
                        </div>
                    </div>
                </div>

                <!-- Client Info -->
                <div class="mt-6 sm:mt-0 sm:ml-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Client Information</h2>
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <img class="h-16 w-16 rounded-full" src="{{asset('images/avatar/01w.jpg')}}"
                                alt="Client">
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">John Smith</h3>
                            <p class="text-sm text-gray-600">john.smith@example.com</p>
                            <p class="text-sm text-gray-600">+996 555 12-34-56</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="mb-6">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <a href="#"
                    class="border-primary-red text-primary-red whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Overview
                </a>
                <a href="#"
                    class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Payment History
                </a>
                <a href="#"
                    class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Issues
                </a>
                <a href="#"
                    class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Documents
                </a>
            </nav>
        </div>
    </div>

    <!-- Vehicle Information -->
    <div class="bg-white shadow-md rounded-xl overflow-hidden mb-6">
        <div class="p-6 sm:p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Vehicle Information</h2>
            <div class="flex flex-col sm:flex-row">
                <div class="sm:w-1/3 mb-4 sm:mb-0">
                    <img class="h-48 w-full object-cover rounded-lg" src="{{asset('images/car.jpg')}}"
                        alt="Vehicle">
                </div>
                <div class="sm:w-2/3 sm:pl-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Vehicle Make</p>
                            <p class="text-lg font-semibold text-gray-900">Toyota</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Vehicle Model</p>
                            <p class="text-lg font-semibold text-gray-900">Camry 2022</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">License Plate</p>
                            <p class="text-lg font-semibold text-gray-900">А123АВ123</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Color</p>
                            <p class="text-lg font-semibold text-gray-900">Silver</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Mileage</p>
                            <p class="text-lg font-semibold text-gray-900">15,230 km</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Fuel Type</p>
                            <p class="text-lg font-semibold text-gray-900">Gasoline</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-sm font-medium text-gray-500">Pickup Location</p>
                        <p class="text-lg font-semibold text-gray-900">Bishkek City Center, Office #101</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment History -->
    <div class="bg-white shadow-md rounded-xl overflow-hidden mb-6">
        <div class="p-6 sm:p-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">Payment History</h2>
                <a href="/payments/create" type="button"
                    class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full bg-primary-red text-white hover:bg-primary-dark">
                    <i class="fas fa-plus-circle mr-1"></i>
                    Add Payment
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Description
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Amount
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- Payment 1 -->
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                June 15, 2023
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                Initial Deposit
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                ₽ 1,500.00
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Paid
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button class="text-primary-red hover:text-primary-dark">
                                    View Receipt
                                </button>
                            </td>
                        </tr>

                        <!-- Payment 2 -->
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                June 20, 2023
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                Final Payment
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                ₽ 1,500.00
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Paid
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button class="text-primary-red hover:text-primary-dark">
                                    View Receipt
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Issues History -->
    <div class="bg-white shadow-md rounded-xl overflow-hidden">
        <div class="p-6 sm:p-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">Issues History</h2>
                <a href="/issues/create" type="button"
                    class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full bg-primary-red text-white hover:bg-primary-dark">
                    <i class="fas fa-plus-circle mr-1"></i>
                    Add Issue
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Type
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Description
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- Issue 1 -->
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                June 18, 2023
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                Minor Damage
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                Small scratch on rear bumper
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Resolved
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button class="text-primary-red hover:text-primary-dark">
                                    View Details
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

        </div>
    </AppLayout>
</template>

<style scoped></style>
