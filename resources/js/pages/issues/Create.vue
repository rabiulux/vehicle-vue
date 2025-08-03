<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';

const breadcrumbs = [
    {
        title: 'Contracts',
        href: '/issues/create',
    },
];



</script>

<template>
    <Head title="Create Contract" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">Add New Issue</h1>

        <form class="space-y-6 bg-white p-6 rounded-xl shadow">
            <!-- Issue Date -->
            <div>
                <label for="contractNumber" class="block text-sm font-medium text-gray-700 mb-1">Contract Number of Issue</label>
                <input type="text" id="contractNumber" name="contractNumber" readonly
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-red focus:border-primary-red" />
            </div>

            <div>
                <label for="driver" class="block text-sm font-medium text-gray-700 mb-1">Driver Name</label>
                <input type="text" id="driver" name="driver"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-red focus:border-primary-red" />
            </div>

            <div>
                <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date of Issue</label>
                <input type="date" id="date" name="date"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-red focus:border-primary-red" />
            </div>

            <!-- Issue Type -->
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Issue Type</label>
                <select id="type" name="type"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-red focus:border-primary-red">
                    <option value="">-- Select Type --</option>
                    <option value="Minor Damage">Minor Damage</option>
                    <option value="Major Damage">Major Damage</option>
                    <option value="Mechanical Issue">Mechanical Issue</option>
                    <option value="Cleanliness">Cleanliness</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-red focus:border-primary-red"
                    placeholder="Describe the issue in detail..."></textarea>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="status" name="status"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-red focus:border-primary-red">
                    <option value="">-- Select Status --</option>
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Resolved">Resolved</option>
                </select>
            </div>

            <!-- Submit -->
            <div class="pt-4">
                <button type="submit"
                    class="inline-flex items-center px-5 py-2 bg-primary-red text-white text-sm font-medium rounded-lg shadow hover:bg-red-600 transition">
                    <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M17.707 8.293a1 1 0 00-1.414 0L10 14.586 6.707 11.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l7-7a1 1 0 000-1.414z" />
                    </svg>
                    Submit Issue
                </button>
            </div>
        </form>

        </div>

    </AppLayout>
</template>

<style scoped>
</style>
