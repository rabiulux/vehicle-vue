<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';

const breadcrumbs = [
    {
        title: 'Contracts',
        href: '/payments/create',
    },
];



onMounted(() => {
    const form = document.getElementById('paymentForm');
    const resetFormBtn = document.getElementById('resetFormBtn');
    const successMessage = document.getElementById('successMessage');
    const paymentMethods = document.querySelectorAll('.payment-method');
    const paymentMethodInput = document.getElementById('paymentMethod');

    paymentMethods.forEach(method => {
        method.addEventListener('click', function () {
            paymentMethods.forEach(m => m.classList.remove('selected'));
            this.classList.add('selected');
            paymentMethodInput.value = this.dataset.method;
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        let isValid = true;

        document.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
        });

        const contract = document.getElementById('contract').value;
        const amount = document.getElementById('amount').value;
        const paymentDate = document.getElementById('paymentDate').value;
        const terms = document.getElementById('terms').checked;

        if (!contract) {
            document.getElementById('contractError').textContent = 'Contract is required';
            isValid = false;
        }
        if (!amount || parseFloat(amount) <= 0) {
            document.getElementById('amountError').textContent = 'Valid amount is required';
            isValid = false;
        }
        if (!paymentDate) {
            document.getElementById('paymentDateError').textContent = 'Payment date is required';
            isValid = false;
        }
        if (!terms) {
            document.getElementById('termsError').textContent = 'You must agree to the terms';
            isValid = false;
        }

        if (isValid) {
            successMessage.style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });

            setTimeout(() => {
                form.reset();
                successMessage.style.display = 'none';
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
                document.querySelector('.payment-method[data-method="cash"]').classList.add('selected');
                paymentMethodInput.value = 'cash';
            }, 3000);
        }
    });

    resetFormBtn.addEventListener('click', function () {
        form.reset();
        successMessage.style.display = 'none';
        document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
        document.querySelector('.payment-method[data-method="cash"]').classList.add('selected');
        paymentMethodInput.value = 'cash';
        document.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
        });
    });
});

</script>

<template>
    <Head title="Create Contract" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Accounting</h1>
                <div class="mt-4 flex space-x-3 sm:mt-0">
                    <Link
                        href="/payments"
                        type="button"
                        class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                    >
                        <i class="fas fa-plus-circle mr-2"></i>
                        All Payment
                    </Link>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="p-6">
                    <div id="successMessage" class="mb-4 rounded-md bg-green-100 p-4 text-green-700 shadow" style="display: none">
                        Payment successfully recorded!
                    </div>

                    <form id="paymentForm">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <!-- Payment Information Section -->
                            <div class="md:col-span-2">
                                <h3 class="mb-4 text-lg font-medium text-gray-900">Payment Information</h3>
                            </div>

                            <!-- Related Contract -->
                            <div class="form-group">
                                <label for="contract" class="form-label">Contract <span class="text-red-600">*</span></label>
                                <select id="contract" name="contract" class="form-input" required>
                                    <option value="">Select Contract</option>
                                    <option value="CON-2023-001">CON-2023-001 - Toyota Camry</option>
                                    <option value="CON-2023-002">CON-2023-002 - Nissan NV200</option>
                                    <option value="CON-2023-003">CON-2023-003 - Hyundai Elantra</option>
                                    <option value="CON-2023-004">CON-2023-004 - Kia Sportage</option>
                                </select>
                                <div class="error-message" id="contractError"></div>
                            </div>

                            <!-- Payment Amount -->
                            <div class="form-group">
                                <label for="amount" class="form-label">Amount <span class="text-red-600">*</span></label>
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-gray-500"></span>
                                    </div>
                                    <input
                                        type="number"
                                        id="amount"
                                        name="amount"
                                        class="form-input pl-8"
                                        placeholder="0.00"
                                        step="0.01"
                                        min="0"
                                        required
                                    />
                                </div>
                                <div class="error-message" id="amountError"></div>
                            </div>

                            <!-- Payment Date -->
                            <div class="form-group">
                                <label for="paymentDate" class="form-label">Payment Date <span class="text-red-600">*</span></label>
                                <input type="date" id="paymentDate" name="paymentDate" class="form-input" required />
                                <div class="error-message" id="paymentDateError"></div>
                            </div>

                            <!-- Payment Method Section -->
                            <div class="mt-4 md:col-span-2">
                                <h3 class="mb-4 text-lg font-medium text-gray-900">Payment Method</h3>
                            </div>

                            <!-- Payment Method Options -->
                            <div class="form-group">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                    <div class="payment-method selected" data-method="cash">
                                        <div class="payment-method-icon bg-green-100">
                                            <i class="fas fa-money-bill-wave text-green-600"></i>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">Cash</div>
                                            <div class="text-sm text-gray-500">On-site payment</div>
                                        </div>
                                    </div>

                                    <div class="payment-method" data-method="bank">
                                        <div class="payment-method-icon bg-blue-100">
                                            <i class="fas fa-university text-blue-600"></i>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">Bank Transfer</div>
                                            <div class="text-sm text-gray-500">Account transfer</div>
                                        </div>
                                    </div>

                                    <div class="payment-method" data-method="other">
                                        <div class="payment-method-icon bg-purple-100">
                                            <i class="fas fa-credit-card text-purple-600"></i>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">Other</div>
                                            <div class="text-sm text-gray-500">Specify in notes</div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="paymentMethod" name="paymentMethod" value="cash" />
                                <div class="error-message" id="paymentMethodError"></div>
                            </div>

                            <!-- Payment Details Section -->
                            <div class="mt-4 md:col-span-2">
                                <h3 class="mb-4 text-lg font-medium text-gray-900">Payment Details</h3>
                            </div>

                            <!-- Reference Number -->
                            <div class="form-group">
                                <label for="referenceNumber" class="form-label">Reference Number</label>
                                <input
                                    type="text"
                                    id="referenceNumber"
                                    name="referenceNumber"
                                    class="form-input"
                                    placeholder="Enter payment reference"
                                />
                            </div>

                            <!-- Payment Notes -->
                            <div class="form-group">
                                <label for="paymentNotes" class="form-label">Payment Notes</label>
                                <textarea
                                    id="paymentNotes"
                                    name="paymentNotes"
                                    rows="3"
                                    class="form-input"
                                    placeholder="Any additional information about this payment"
                                ></textarea>
                            </div>

                            <!-- Attachments Section -->
                            <div class="mt-4 md:col-span-2">
                                <h3 class="mb-4 text-lg font-medium text-gray-900">Attachments</h3>
                            </div>

                            <!-- Receipt Upload -->
                            <div class="form-group">
                                <label class="form-label">Receipt</label>
                                <div class="file-upload mt-1">
                                    <i class="fas fa-upload mb-2 text-3xl text-gray-400"></i>
                                    <div class="flex text-sm text-gray-600">
                                        <label
                                            for="receiptUpload"
                                            class="text-primary-red hover:text-primary-dark relative cursor-pointer rounded-md bg-white font-medium"
                                        >
                                            <span>Upload receipt</span>
                                            <input id="receiptUpload" name="receiptUpload" type="file" class="sr-only" accept="image/*,.pdf" />
                                        </label>
                                        <p class="pl-1">or drag and drop</p>
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">PNG, JPG, PDF up to 10MB</p>
                                </div>
                                <div class="error-message" id="receiptUploadError"></div>
                            </div>

                            <!-- Terms and Conditions -->
                            <div class="form-group mt-4 flex items-start md:col-span-2">
                                <div class="flex h-5 items-center">
                                    <input
                                        id="terms"
                                        name="terms"
                                        type="checkbox"
                                        class="focus:ring-primary-red text-primary-red h-4 w-4 rounded border-gray-300"
                                    />
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="terms" class="font-medium text-gray-700"
                                        >I agree to the <a href="#" class="text-primary-red hover:underline">Terms and Conditions</a> and
                                        <a href="#" class="text-primary-red hover:underline">Privacy Policy</a></label
                                    >
                                </div>
                                <div class="error-message" id="termsError"></div>
                            </div>

                            <!-- Submit Button -->
                            <div class="mt-6 flex justify-end">
                                <button
                                    type="button"
                                    id="resetFormBtn"
                                    class="focus:ring-primary-red mr-4 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition duration-300 hover:bg-gray-50 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                                >
                                    Reset
                                </button>
                                <button
                                    type="submit"
                                    class="bg-primary-red hover:bg-primary-dark focus:ring-primary-red inline-flex items-center rounded-md border border-transparent px-6 py-3 text-base font-medium text-white transition duration-300 focus:ring-2 focus:ring-offset-2 focus:outline-none"
                                >
                                    Record Payment
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
     
    </AppLayout>
</template>

<style scoped>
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

.payment-method {
    border: 2px solid transparent;
    border-radius: 0.375rem;
    padding: 0.75rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.payment-method:hover {
    border-color: #dc2626;
    background-color: #fef2f2;
}

.payment-method.selected {
    border-color: #dc2626;
    background-color: #fef2f2;
}

.payment-method-icon {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    margin-right: 0.75rem;
}

.file-upload {
    border: 2px dashed #d1d5db;
    border-radius: 0.375rem;
    padding: 1.5rem;
    text-align: center;
    transition: border-color 0.15s ease-in-out;
}

.file-upload:hover {
    border-color: #dc2626;
}
</style>
