<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
// import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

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
                    <h1 class="text-2xl font-bold text-gray-900">Vehicle Garage</h1>
                    <p class="mt-1 text-sm text-gray-600">Manage your fleet of vehicles</p>
                </div>
                <div class="mt-4 flex space-x-3 sm:mt-0">
                    <Link
                        href="/vehicles/create"
                        type="button"
                        class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                    >
                        <i class="fas fa-plus mr-2"></i>
                        Add Vehicle
                    </Link>

                </div>
            </div>

            <!-- Vehicle Inventory Stats -->
            <div class="mb-6">
                <h2 class="mb-4 text-lg font-semibold text-gray-900">Vehicle Inventory Overview</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <!-- Total Vehicles -->
                    <div class="flex items-center rounded-lg bg-white p-4 shadow">
                        <div class="bg-primary-red flex-shrink-0 rounded-md p-3">
                            <i class="fas fa-car text-xl text-white"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Total Vehicles</p>
                            <p class="text-2xl font-bold text-gray-900">24</p>
                        </div>
                    </div>

                    <!-- Vehicles Rented -->
                    <div class="flex items-center rounded-lg bg-white p-4 shadow">
                        <div class="flex-shrink-0 rounded-md bg-green-500 p-3">
                            <i class="fas fa-car-side text-xl text-white"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Vehicles Rented</p>
                            <p class="text-2xl font-bold text-gray-900">12</p>
                        </div>
                    </div>

                    <!-- Available Vehicles -->
                    <div class="flex items-center rounded-lg bg-white p-4 shadow">
                        <div class="flex-shrink-0 rounded-md bg-blue-500 p-3">
                            <i class="fas fa-check-circle text-xl text-white"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Available</p>
                            <p class="text-2xl font-bold text-gray-900">12</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter Controls -->
            <div class="mb-6 flex flex-col items-start justify-between space-y-4 sm:flex-row sm:items-center sm:space-y-0">
                <div class="w-full sm:w-64">
                    <div class="relative rounded-md shadow-sm">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            placeholder="Search vehicles..."
                            class="focus:ring-primary-red focus:border-primary-red block w-full rounded-md border border-gray-300 py-2 pr-3 pl-10 transition duration-150"
                        />
                    </div>
                </div>
                <div class="flex space-x-3">
                    <select
                        id="statusFilter"
                        class="focus:ring-primary-red focus:border-primary-red block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm transition duration-150"
                    >
                        <option value="">All Status</option>
                        <option value="available">Available</option>
                        <option value="rented">Rented</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                    <select
                        id="typeFilter"
                        class="focus:ring-primary-red focus:border-primary-red block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm transition duration-150"
                    >
                        <option value="">All Types</option>
                        <option value="car">Cars</option>
                        <option value="suv">SUVs</option>
                        <option value="truck">Trucks</option>
                        <option value="van">Vans</option>
                    </select>
                </div>
            </div>

            <!-- Vehicle Grid -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <!-- Vehicle 1 -->
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <div class="relative">
                        <img class="h-48 w-full object-cover" src="{{asset('images/car.jpg')}}" alt="Toyota Camry" />
                        <span class="absolute top-2 right-2 rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">
                            Available
                        </span>
                    </div>
                    <div class="px-4 py-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Toyota Camry</h3>
                                <p class="text-sm text-gray-500">Sedan • 2022</p>
                            </div>
                            <span class="text-sm font-medium text-gray-900">KM: 15,230</span>
                        </div>
                        <div class="mt-4 flex justify-between">
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium"><i class="fas fa-eye mr-1"></i> View</button>
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Vehicle 2 -->
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <div class="relative">
                        <img class="h-48 w-full object-cover" src="{{asset('images/car.jpg')}}" alt="Hyundai Santa Fe" />
                        <span class="absolute top-2 right-2 rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-800"> Rented </span>
                    </div>
                    <div class="px-4 py-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Hyundai Santa Fe</h3>
                                <p class="text-sm text-gray-500">SUV • 2021</p>
                            </div>
                            <span class="text-sm font-medium text-gray-900">KM: 28,450</span>
                        </div>
                        <div class="mt-4 flex justify-between">
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium"><i class="fas fa-eye mr-1"></i> View</button>
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Vehicle 3 -->
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <div class="relative">
                        <img class="h-48 w-full object-cover" src="{{asset('images/car.jpg')}}" alt="Mitsubishi L200" />
                        <span class="absolute top-2 right-2 rounded-full bg-yellow-100 px-2 py-1 text-xs font-semibold text-yellow-800">
                            Maintenance
                        </span>
                    </div>
                    <div class="px-4 py-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Mitsubishi L200</h3>
                                <p class="text-sm text-gray-500">Truck • 2020</p>
                            </div>
                            <span class="text-sm font-medium text-gray-900">KM: 42,780</span>
                        </div>
                        <div class="mt-4 flex justify-between">
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium"><i class="fas fa-eye mr-1"></i> View</button>
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Vehicle 4 -->
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <div class="relative">
                        <img class="h-48 w-full object-cover" src="{{asset('images/car.jpg')}}" alt="Nissan NV200" />
                        <span class="absolute top-2 right-2 rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">
                            Available
                        </span>
                    </div>
                    <div class="px-4 py-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Nissan NV200</h3>
                                <p class="text-sm text-gray-500">Van • 2021</p>
                            </div>
                            <span class="text-sm font-medium text-gray-900">KM: 12,670</span>
                        </div>
                        <div class="mt-4 flex justify-between">
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium"><i class="fas fa-eye mr-1"></i> View</button>
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Vehicle 5 -->
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <div class="relative">
                        <img class="h-48 w-full object-cover" src="{{asset('images/car.jpg')}}" alt="Kia Sorento" />
                        <span class="absolute top-2 right-2 rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-800"> Rented </span>
                    </div>
                    <div class="px-4 py-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Kia Sorento</h3>
                                <p class="text-sm text-gray-500">SUV • 2022</p>
                            </div>
                            <span class="text-sm font-medium text-gray-900">KM: 8,320</span>
                        </div>
                        <div class="mt-4 flex justify-between">
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium"><i class="fas fa-eye mr-1"></i> View</button>
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Vehicle 6 -->
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <div class="relative">
                        <img class="h-48 w-full object-cover" src="{{asset('images/car.jpg')}}" alt="Toyota Hilux" />
                        <span class="absolute top-2 right-2 rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">
                            Available
                        </span>
                    </div>
                    <div class="px-4 py-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Toyota Hilux</h3>
                                <p class="text-sm text-gray-500">Pickup • 2020</p>
                            </div>
                            <span class="text-sm font-medium text-gray-900">KM: 35,120</span>
                        </div>
                        <div class="mt-4 flex justify-between">
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium"><i class="fas fa-eye mr-1"></i> View</button>
                            <button class="text-primary-red hover:text-primary-dark text-sm font-medium">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex items-center justify-between">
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
                            Showing <span class="font-medium">1</span> to <span class="font-medium">6</span> of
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
