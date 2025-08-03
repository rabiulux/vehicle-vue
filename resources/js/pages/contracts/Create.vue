<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const breadcrumbs = [
    {
        title: 'Contracts',
        href: '/contracts/create',
    },
];

const selectedType = ref('');
const showVehicleFields = ref(false);

// Watch for changes and update conditionally
watch(selectedType, (val) => {
    showVehicleFields.value = ['short_rental', 'long_rental', 'leasing'].includes(val);
});
</script>

<template>
    <Head title="Create Contract" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="mb-8">
                <h1 class="text-3xl font-semibold text-gray-900">Create New Contract</h1>
                <p class="mt-1 text-sm text-gray-600">Select a contract type to begin.</p>
            </div>

            <div class="rounded-xl bg-white shadow-md">
                <div class="p-6 sm:p-8">
                    <form id="contractForm" class="space-y-6">
                        
                        <!-- Step 1: Contract Type -->
                        <div>
                            <label for="contractType" class="mb-1 block text-sm font-medium text-gray-800">
                                Contract Type <span class="text-red-500">*</span>
                            </label>
                            <select
                                v-model="selectedType"
                                id="contractType"
                                name="contractType"
                                required
                                class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 px-4 py-2.5"
                            >
                                <option disabled value="">Select a contract type</option>
                                <optgroup label="Rental">
                                    <option value="short_rental">Short-term Rental</option>
                                    <option value="long_rental">Long-term Rental</option>
                                </optgroup>
                                <option value="leasing">Leasing</option>
                                <option value="installment">Installment (Monthly Payments)</option>
                                <option value="buyout">Vehicle Buyout</option>
                            </select>
                        </div>

                        <!-- Step 2: Dynamic Fields -->
                        <div v-if="selectedType" class="space-y-6">
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label for="companyName" class="mb-1 block text-sm font-medium text-gray-800">
                                        Company Name (Vehicle Provider) <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="companyName"
                                        name="companyName"
                                        required
                                        class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 px-4 py-2.5"
                                        placeholder="e.g. Smart Motors Ltd."
                                    />
                                </div>

                                <div>
                                    <label for="clientName" class="mb-1 block text-sm font-medium text-gray-800">
                                        Client Name (Individual or Company) <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="clientName"
                                        name="clientName"
                                        required
                                        class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 px-4 py-2.5"
                                        placeholder="e.g. John Doe"
                                    />
                                </div>

                                <div class="md:col-span-2">
                                    <label for="rentalTerms" class="mb-1 block text-sm font-medium text-gray-800">
                                        Rental Terms <span class="text-red-500">*</span>
                                    </label>
                                    <textarea
                                        id="rentalTerms"
                                        name="rentalTerms"
                                        rows="4"
                                        required
                                        class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 px-4 py-2.5"
                                        placeholder="Specify terms, restrictions, and details here..."
                                    ></textarea>
                                </div>

                                <div>
                                    <label for="startDate" class="mb-1 block text-sm font-medium text-gray-800">
                                        Start Date <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="date"
                                        id="startDate"
                                        name="startDate"
                                        required
                                        class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 px-4 py-2.5"
                                    />
                                </div>

                                <div>
                                    <label for="endDate" class="mb-1 block text-sm font-medium text-gray-800">
                                        End Date <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="date"
                                        id="endDate"
                                        name="endDate"
                                        required
                                        class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 px-4 py-2.5"
                                    />
                                </div>

                                <div>
                                    <label for="dailyRentalPrice" class="mb-1 block text-sm font-medium text-gray-800">
                                        Daily rental price (KGS) <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-500">₽</span>
                                        <input
                                            type="number"
                                            id="dailyRentalPrice"
                                            name="dailyRentalPrice"
                                            min="0"
                                            step="0.01"
                                            required
                                            class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 py-2.5 pr-3 pl-7"
                                            placeholder="0.00"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label for="deposit" class="mb-1 block text-sm font-medium text-gray-800">
                                        Deposit (KGS) <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-500">₽</span>
                                        <input
                                            type="number"
                                            id="deposit"
                                            name="deposit"
                                            min="0"
                                            step="0.01"
                                            required
                                            class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 py-2.5 pr-3 pl-7"
                                            placeholder="0.00"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label for="pickupTime" class="mb-1 block text-sm font-medium text-gray-800">
                                        Pickup time <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="date"
                                        id="pickupTime"
                                        name="pickupTime"
                                        required
                                        class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 px-4 py-2.5"
                                    />
                                </div>

                                <div>
                                    <label for="returnTime" class="mb-1 block text-sm font-medium text-gray-800">
                                        Return Time <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="date"
                                        id="returnTime"
                                        name="returnTime"
                                        required
                                        class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 px-4 py-2.5"
                                    />
                                </div>

                                <div>
                                    <label for="contractNumber" class="mb-1 block text-sm font-medium text-gray-800">
                                        Contract Number
                                    </label>
                                    <input
                                        type="text"
                                        id="contractNumber"
                                        name="contractNumber"
                                        readonly
                                        class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-2.5 text-gray-600"
                                        value="CONTRACT-2025-0001"
                                    />
                                    <p class="mt-1 text-xs text-gray-500">Auto-generated</p>
                                </div>
                            </div>

                            <!-- Vehicle Info -->
                            <div v-if="showVehicleFields">
                                <h3 class="mt-6 mb-4 text-lg font-semibold text-gray-900">Vehicle Information</h3>
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div>
                                        <label for="vehicleMake" class="mb-1 block text-sm font-medium text-gray-800">
                                            Vehicle Make <span class="text-red-500">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            id="vehicleMake"
                                            name="vehicleMake"
                                            class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 px-4 py-2.5"
                                            placeholder="e.g. Toyota"
                                        />
                                    </div>
                                    <div>
                                        <label for="vehicleModel" class="mb-1 block text-sm font-medium text-gray-800">
                                            Vehicle Model <span class="text-red-500">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            id="vehicleModel"
                                            name="vehicleModel"
                                            class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 px-4 py-2.5"
                                            placeholder="e.g. Corolla 2022"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- File Upload -->
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label for="beforeUpload" class="mb-1 block text-sm font-medium text-gray-700"> Before Contract </label>
                                    <div class="flex flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 px-6 py-8">
                                        <i class="fas fa-cloud-upload-alt mb-2 text-3xl text-gray-400"></i>
                                        <label for="beforeUpload" class="text-primary-red cursor-pointer text-sm font-medium hover:underline">
                                            Click to upload
                                            <input
                                                id="beforeUpload"
                                                name="beforeUpload"
                                                type="file"
                                                class="sr-only"
                                                accept="image/*,video/*"
                                                multiple
                                            />
                                        </label>
                                        <p class="mt-1 text-xs text-gray-500">Images/Videos before rental. Max 10MB each.</p>
                                    </div>
                                </div>

                                <div>
                                    <label for="afterUpload" class="mb-1 block text-sm font-medium text-gray-700"> After Contract </label>
                                    <div class="flex flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 px-6 py-8">
                                        <i class="fas fa-cloud-upload-alt mb-2 text-3xl text-gray-400"></i>
                                        <label for="afterUpload" class="text-primary-red cursor-pointer text-sm font-medium hover:underline">
                                            Click to upload
                                            <input
                                                id="afterUpload"
                                                name="afterUpload"
                                                type="file"
                                                class="sr-only"
                                                accept="image/*,video/*"
                                                multiple
                                            />
                                        </label>
                                        <p class="mt-1 text-xs text-gray-500">Images/Videos after return. Max 10MB each.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Comments -->
                            <div class="md:col-span-2">
                                <label for="comments" class="mb-1 block text-sm font-medium text-gray-800">Comments <span class="text-gray-500">(If any)</span></label>
                                <textarea
                                    id="comments"
                                    name="comments"
                                    rows="4"
                                    class="focus:ring-primary-red focus:border-primary-red w-full rounded-lg border border-gray-300 px-4 py-2.5"
                                    placeholder="Any additional notes..."
                                ></textarea>
                            </div>

                            <!-- Terms & Submit -->
                            <div class="flex items-start">
                                <input
                                    id="terms"
                                    name="terms"
                                    type="checkbox"
                                    required
                                    class="text-primary-red focus:ring-primary-red h-4 w-4 rounded border-gray-300"
                                />
                                <label for="terms" class="ml-2 text-sm text-gray-700">
                                    I agree to the <a href="#" class="text-primary-red hover:underline">Terms of Service</a>
                                    and <a href="#" class="text-primary-red hover:underline">Privacy Policy</a>.
                                </label>
                            </div>

                            <div class="flex justify-end">
                                <button
                                    type="submit"
                                    class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-lg px-6 py-3 text-base font-medium text-white shadow transition focus:ring-2 focus:ring-offset-2 focus:outline-none"
                                >
                                    <i class="fas fa-file-contract mr-2"></i>
                                    Create Contract
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped></style>
