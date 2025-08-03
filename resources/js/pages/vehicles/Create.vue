<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const breadcrumbs = [
    {
        title: 'Create Vehicle',
        href: '/vehicle/create',
    },
];
</script>

<template>
    <Head title="Create Vehicle" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8"> -->
            <!-- Page Header -->
            <div class="mb-6 flex flex-col items-start justify-between sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Add New Vehicle</h1>
                    <p class="mt-1 text-sm text-gray-600">Enter vehicle details to add it to your garage.</p>
                </div>
                <div class="mt-4 flex space-x-3 sm:mt-0">
                    <Link
                        href="/vehicles"
                        type="button"
                        class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                    >
                        <i class="fas fa-plus mr-2"></i>
                        All Vehicles
                    </Link>
                </div>
            </div>

            <!-- Form -->
            <form class="space-y-6 rounded-lg bg-white p-6 shadow" enctype="multipart/form-data">
                <!-- Vehicle Info -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="make" class="block text-sm font-medium text-gray-700">Make</label>
                        <input
                            type="text"
                            id="make"
                            name="make"
                            class="focus:ring-primary-red focus:border-primary-red mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm"
                            placeholder="Toyota"
                        />
                    </div>
                    <div>
                        <label for="model" class="block text-sm font-medium text-gray-700">Model</label>
                        <input
                            type="text"
                            id="model"
                            name="model"
                            class="focus:ring-primary-red focus:border-primary-red mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm"
                            placeholder="Camry"
                        />
                    </div>
                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700">Year</label>
                        <input
                            type="number"
                            id="year"
                            name="year"
                            class="focus:ring-primary-red focus:border-primary-red mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm"
                            placeholder="2022"
                        />
                    </div>
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                        <select
                            id="type"
                            name="type"
                            class="focus:ring-primary-red focus:border-primary-red mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm"
                        >
                            <option value="">Select Type</option>
                            <option value="car">Car</option>
                            <option value="suv">SUV</option>
                            <option value="truck">Truck</option>
                            <option value="van">Van</option>
                            <option value="pickup">Pickup</option>
                        </select>
                    </div>
                </div>

                <!-- More Details -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                        <select
                            id="status"
                            name="status"
                            class="focus:ring-primary-red focus:border-primary-red mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm"
                        >
                            <option value="available">Available</option>
                            <option value="rented">Rented</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                    <div>
                        <label for="mileage" class="block text-sm font-medium text-gray-700">Mileage (KM)</label>
                        <input
                            type="number"
                            id="mileage"
                            name="mileage"
                            class="focus:ring-primary-red focus:border-primary-red mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm"
                            placeholder="15320"
                        />
                    </div>
                </div>

                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700">Vehicle Image</label>
                    <div class="mt-1 flex items-center">
                        <input
                            type="file"
                            accept="image/*"
                            id="image"
                            name="image"
                            class="focus:ring-primary-red focus:border-primary-red block w-full rounded-md border border-gray-300 p-2 text-sm text-gray-700"
                        />
                    </div>
                    <div class="mt-4">
                        <img
                            id="imagePreview"
                            src="https://placehold.co/400x300?text=Preview"
                            alt="Image Preview"
                            class="w-full max-w-md rounded-md border border-gray-200 object-cover shadow"
                        />
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end space-x-4 pt-6">
                    <a
                        href="/vehicles"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition duration-300 hover:bg-gray-50"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                    >
                        <i class="fas fa-save mr-2"></i>
                        Save Vehicle
                    </button>
                </div>
            </form>
            <!-- </div> -->
        </div>
    </AppLayout>
</template>

<style scoped></style>
