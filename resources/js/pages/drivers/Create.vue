<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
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

             <div class="mb-6 flex flex-col items-start justify-between sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Add New Driver</h1>
                    <p class="mt-1 text-sm text-gray-600">Enter drivers details.</p>
                </div>
                <div class="mt-4 flex space-x-3 sm:mt-0">
                    <Link
                        href="/drivers"
                        type="button"
                        class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                    >
                        <i class="fas fa-plus mr-2"></i>
                        All Drivers
                    </Link>
                </div>
            </div>



    <div class="bg-white shadow-md rounded-xl">
        <div class="p-6 sm:p-8">

             <!-- Driver Form -->
      <form id="driverForm" class="bg-white p-6 rounded shadow">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="md:col-span-2">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Personal Information</h2>
          </div>
          <div>
            <label class="block mb-1 font-medium">Full Name <span class="text-red-600">*</span></label>
            <input type="text" class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" required />
          </div>
          <div>
            <label class="block mb-1 font-medium">Email <span class="text-red-600">*</span></label>
            <input type="email" class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" required />
          </div>
          <div>
            <label class="block mb-1 font-medium">Mobile Number <span class="text-red-600">*</span></label>
            <input type="tel" class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" required />
          </div>

          <div>
            <label class="block mb-1 font-medium">Photo <span class="text-red-600">*</span></label>
            <input type="file" accept="image/*" class="w-full border rounded px-4 py-2 bg-white" required />
          </div>

          <div class="md:col-span-2">
            <h2 class="text-lg font-semibold text-gray-800 mt-6 mb-2">ID Documents</h2>
          </div>
          <div>
            <label class="block mb-1 font-medium">Passport Number <span class="text-red-600">*</span></label>
            <input type="text" class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" required />
          </div>
          <div>
            <label class="block mb-1 font-medium">Passport Scan <span class="text-red-600">*</span></label>
            <input type="file" accept="image/*" class="w-full border rounded px-4 py-2 bg-white" required />
          </div>



          <div class="md:col-span-2">
            <h2 class="text-lg font-semibold text-gray-800 mt-6 mb-2">Driver License</h2>
          </div>
          <div>
            <label class="block mb-1 font-medium">License Number <span class="text-red-600">*</span></label>
            <input type="text" class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" required />
          </div>
          <div>
            <label class="block mb-1 font-medium">License Type <span class="text-red-600">*</span></label>
            <select class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" required>
              <option value="">Select license type</option>
              <option value="A">A</option>
              <option value="B">B</option>
              <option value="C">C</option>
              <option value="D">D</option>
              <option value="E">E</option>
            </select>
          </div>
          <div>
            <label class="block mb-1 font-medium">License Scan <span class="text-red-600">*</span></label>
            <input type="file" accept="image/*" class="w-full border rounded px-4 py-2 bg-white" required />
          </div>

          <div class="md:col-span-2">
            <h2 class="text-lg font-semibold text-gray-800 mt-6 mb-2">Experience</h2>
          </div>
          <div>
            <label class="block mb-1 font-medium">Years of Experience <span class="text-red-600">*</span></label>
            <input type="number" min="0" class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" required />
          </div>
          <div>
            <label class="block mb-1 font-medium">Experience Description</label>
            <textarea class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
          </div>

          <div class="md:col-span-2">
            <h2 class="text-lg font-semibold text-gray-800 mt-6 mb-2">Additional Information</h2>
          </div>
          <div>
            <label class="block mb-1 font-medium">Address</label>
            <input type="text" class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" />
          </div>
          <div>
            <label class="block mb-1 font-medium">City</label>
            <input type="text" class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" />
          </div>
          <div>
            <label class="block mb-1 font-medium">Region</label>
            <select class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500">
              <option value="">Select region</option>
              <option value="chui">Chui</option>
              <option value="osh">Osh</option>
              <option value="jalalabad">Jalal-Abad</option>
              <option value="batken">Batken</option>
              <option value="naryn">Naryn</option>
              <option value="talas">Talas</option>
              <option value="issyk-kul">Issyk-Kul</option>
            </select>
          </div>
          <div class="md:col-span-2">
            <label class="block mb-1 font-medium">Additional Notes</label>
            <textarea class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
          </div>
        </div>

        <div class="flex items-start mt-6">
          <input type="checkbox" class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded" id="terms" required />
          <label for="terms" class="ml-2 text-sm text-gray-700">
            I agree to the <a href="#" class="text-red-600 hover:underline">Terms and Conditions</a> and <a href="#" class="text-red-600 hover:underline">Privacy Policy</a>
          </label>
        </div>

        <div class="mt-6 flex justify-end">
          <button type="reset" class="mr-4 bg-white border border-gray-300 px-4 py-2 rounded-md text-gray-700 hover:bg-gray-50">
            Reset
          </button>
          <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-md hover:bg-red-700">
            Create Driver
          </button>
        </div>
      </form>

        </div>
    </div>
        </div>
    </AppLayout>
</template>

<style scoped></style>
