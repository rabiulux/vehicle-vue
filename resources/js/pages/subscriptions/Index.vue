<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Subscription',
        href: '/subscription',
    },
];
</script>

<template>
    <Head title="Subscription" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <section class="">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <!-- Checkout Form -->
                    <div class="overflow-hidden rounded-lg bg-white">
                        <div class="p-6">
                            <!-- Pricing Cards -->
                            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                                <div class="plan-card relative flex flex-col overflow-hidden rounded-lg border-0 border-red-600 bg-white shadow-lg">
                                    <div class="bg-red-600 px-6 py-8">
                                        <h3 class="text-2xl font-bold text-white">Pay-per-Check</h3>
                                        <p class="mt-2 text-red-100">Perfect for occasional users</p>
                                    </div>
                                    <div class="flex h-full flex-col px-6 py-8">
                                        <div>
                                            <div class="flex items-baseline">
                                                <span class="text-4xl font-extrabold text-gray-900">200–500</span>
                                                <span class="ml-2 text-xl text-gray-500">KGS / check</span>
                                            </div>
                                            <p class="mt-2 text-gray-500">(~$2.50–$6.25 USD)</p>
                                            <ul class="mt-6 space-y-3">
                                                <li class="flex items-start">
                                                    <i class="fas fa-check mt-1 text-green-500"></i
                                                    ><span class="ml-3">Single access to driver records</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">No monthly commitment</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <i class="fas fa-check mt-1 text-green-500"></i
                                                    ><span class="ml-3">Perfect for one-time checks</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <i class="fas fa-check mt-1 text-green-500"></i
                                                    ><span class="ml-3">Quick and easy verification</span>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="mt-auto pt-8">
                                            <button
                                                type="button"
                                                class="w-full rounded-md bg-red-600 px-5 py-3 text-center font-medium text-white hover:bg-red-700"
                                            >
                                                Select Pay-per-Check
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="plan-card relative flex flex-col overflow-hidden rounded-lg border-0 border-red-600 bg-white shadow-lg">
                                    <div class="bg-red-600 px-6 py-8">
                                        <h3 class="text-2xl font-bold text-white">Basic Subscription</h3>
                                        <p class="mt-2 text-red-100">Essential features for growing businesses</p>
                                    </div>
                                    <div class="flex h-full flex-col px-6 py-8">
                                        <div>
                                            <div class="flex items-baseline">
                                                <span class="text-4xl font-extrabold text-gray-900">$10</span>
                                                <span class="ml-2 text-xl text-gray-500">/month</span>
                                            </div>
                                            <ul class="mt-6 space-y-3">
                                                <li class="flex items-start">
                                                    <i class="fas fa-check mt-1 text-green-500"></i
                                                    ><span class="ml-3">Access to driver rating database</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <i class="fas fa-check mt-1 text-green-500"></i
                                                    ><span class="ml-3">Contract tracking dashboard</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <i class="fas fa-check mt-1 text-green-500"></i
                                                    ><span class="ml-3">Create and manage contracts</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <i class="fas fa-times mt-1 text-red-500"></i
                                                    ><span class="ml-3 text-gray-500 line-through">Advanced reporting tools</span>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="mt-auto pt-8">
                                            <button
                                                type="button"
                                                class="w-full rounded-md bg-red-600 px-5 py-3 text-center font-medium text-white hover:bg-red-700"
                                            >
                                                Select Basic
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- Premium Plan -->
                                <div class="plan-card relative flex flex-col overflow-hidden rounded-lg border-0 border-red-600 bg-white shadow-lg">
                                    <!-- Badge -->
                                    <div
                                        class="absolute top-11 right-0 z-10 translate-x-8 -translate-y-4 rotate-45 transform bg-white px-6 py-1 text-xs font-bold text-black shadow-md"
                                    >
                                        MOST POPULAR
                                    </div>
                                    <div class="bg-red-600 px-6 py-8">
                                        <h3 class="text-2xl font-bold text-white">Premium Subscription</h3>
                                        <p class="mt-2 text-red-100">Complete solution for established businesses</p>
                                    </div>
                                    <div class="flex h-full flex-col px-6 py-8">
                                        <div>
                                            <div class="flex items-baseline">
                                                <span class="text-4xl font-extrabold text-gray-900">$30</span>
                                                <span class="ml-2 text-xl text-gray-500">/month</span>
                                            </div>
                                            <ul class="mt-6 space-y-3">
                                                <li class="flex items-start">
                                                    <i class="fas fa-check mt-1 text-green-500"></i
                                                    ><span class="ml-3">All Basic features included</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">Advanced reporting tools</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <i class="fas fa-check mt-1 text-green-500"></i
                                                    ><span class="ml-3">API access for integration</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <i class="fas fa-check mt-1 text-green-500"></i
                                                    ><span class="ml-3">Priority customer support</span>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="mt-auto pt-8">
                                            <button
                                                type="button"
                                                class="w-full rounded-md bg-red-600 px-5 py-3 text-center font-medium text-white hover:bg-red-700"
                                            >
                                                Select Premium
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Create New Agreement Button -->
            <div class="flex justify-center">
                <Link
                    href="subscriptions/create"
                    class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-6 py-3 text-base font-medium text-white shadow-sm transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                >
                    <i class="fas fa-plus-circle mr-2"></i>
                    Subscribe Now
                </Link>
            </div>

            </section>


        </div>
    </AppLayout>
</template>

<style scoped>
.plan-card {
    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
    border: 2px solid transparent;
}

.plan-card:hover {
    transform: translateY(-5px);
    box-shadow:
        0 10px 15px -3px rgba(0, 0, 0, 0.1),
        0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.plan-card.selected {
    border-color: #dc2626;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.3);
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.form-input {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    transition: border-color 0.15s ease-in-out;
}

.form-input:focus {
    outline: none;
    border-color: #dc2626;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
}
</style>
