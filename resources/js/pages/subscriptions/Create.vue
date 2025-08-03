<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
// import PlaceholderPattern from '../components/PlaceholderPattern.vue';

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
                    <!-- Success Message (Hidden by default) -->
                    <div class="success-message hidden" id="successMessage">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3 text-xl text-yellow-600"></i>
                            <div>
                                <p class="font-medium">Payment successful!</p>
                                <p class="text-sm">Your subscription has been activated.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Checkout Form -->
                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="p-6">
                            <form id="checkoutForm">
                                <!-- Pricing Models Section -->
                                <div class="md:col-span-2">
                                    <h3 class="mb-4 text-lg font-medium text-gray-900">Choose Your Plan</h3>
                                </div>

                                <!-- Pricing Cards -->
                                <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                                    <div
                                        class="plan-card relative flex flex-col overflow-hidden rounded-lg border-0 border-red-600 bg-white shadow-lg"
                                    >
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
                                                        <i class="fas fa-check mt-1 text-green-500"></i
                                                        ><span class="ml-3">No monthly commitment</span>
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

                                    <div
                                        class="plan-card relative flex flex-col overflow-hidden rounded-lg border-0 border-red-600 bg-white shadow-lg"
                                    >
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
                                    <div
                                        class="plan-card relative flex flex-col overflow-hidden rounded-lg border-0 border-red-600 bg-white shadow-lg"
                                    >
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
                                                        <i class="fas fa-check mt-1 text-green-500"></i
                                                        ><span class="ml-3">Advanced reporting tools</span>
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

                                <hr class="my-8 border-red-200" />

                                <!-- Payment Method Section -->
                                <div class="mt-4 md:col-span-2">
                                    <h3 class="mb-4 text-lg font-medium text-gray-900">Payment Method</h3>
                                </div>

                                <!-- Payment Options -->
                                <div class="form-group">
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                        <div
                                            class="hover:border-primary-red flex cursor-pointer items-center rounded-lg border border-gray-200 bg-white p-4"
                                        >
                                            <input
                                                type="radio"
                                                id="payment-card"
                                                name="paymentMethod"
                                                value="card"
                                                class="text-primary-red focus:ring-primary-red h-4 w-4 border-gray-300"
                                                checked
                                            />
                                            <label for="payment-card" class="ml-3 block text-sm font-medium text-gray-700">
                                                <i class="far fa-credit-card mr-2"></i> Credit/Debit Card
                                            </label>
                                        </div>
                                        <div
                                            class="hover:border-primary-red flex cursor-pointer items-center rounded-lg border border-gray-200 bg-white p-4"
                                        >
                                            <input
                                                type="radio"
                                                id="payment-paypal"
                                                name="paymentMethod"
                                                value="paypal"
                                                class="text-primary-red focus:ring-primary-red h-4 w-4 border-gray-300"
                                            />
                                            <label for="payment-paypal" class="ml-3 block text-sm font-medium text-gray-700">
                                                <i class="fab fa-paypal mr-2"></i> PayPal
                                            </label>
                                        </div>
                                        <div
                                            class="hover:border-primary-red flex cursor-pointer items-center rounded-lg border border-gray-200 bg-white p-4"
                                        >
                                            <input
                                                type="radio"
                                                id="payment-bank"
                                                name="paymentMethod"
                                                value="bank"
                                                class="text-primary-red focus:ring-primary-red h-4 w-4 border-gray-300"
                                            />
                                            <label for="payment-bank" class="ml-3 block text-sm font-medium text-gray-700">
                                                <i class="fas fa-university mr-2"></i> Bank Transfer
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Billing Information Section -->
                                <div class="mt-4 md:col-span-2">
                                    <h3 class="mb-4 text-lg font-medium text-gray-900">Billing Information</h3>
                                </div>

                                <!-- Billing Details -->
                                <div class="form-group">
                                    <label for="cardName" class="form-label">Cardholder Name <span class="text-red-600">*</span></label>
                                    <input
                                        type="text"
                                        id="cardName"
                                        name="cardName"
                                        class="form-input"
                                        placeholder="Enter cardholder name"
                                        required
                                    />
                                    <div class="error-message" id="cardNameError"></div>
                                </div>

                                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                    <div class="form-group">
                                        <label for="cardNumber" class="form-label">Card Number <span class="text-red-600">*</span></label>
                                        <input
                                            type="text"
                                            id="cardNumber"
                                            name="cardNumber"
                                            class="form-input"
                                            placeholder="XXXX XXXX XXXX XXXX"
                                            required
                                        />
                                        <div class="error-message" id="cardNumberError"></div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-6">
                                        <div class="form-group">
                                            <label for="expiryDate" class="form-label">Expiry Date <span class="text-red-600">*</span></label>
                                            <input type="text" id="expiryDate" name="expiryDate" class="form-input" placeholder="MM/YY" required />
                                            <div class="error-message" id="expiryDateError"></div>
                                        </div>

                                        <div class="form-group">
                                            <label for="cvv" class="form-label">CVV <span class="text-red-600">*</span></label>
                                            <input type="text" id="cvv" name="cvv" class="form-input" placeholder="XXX" required />
                                            <div class="error-message" id="cvvError"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Billing Address -->
                                <div class="mt-4 md:col-span-2">
                                    <h3 class="mb-4 text-lg font-medium text-gray-900">Billing Address</h3>
                                </div>

                                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                    <div class="form-group">
                                        <label for="address" class="form-label">Address <span class="text-red-600">*</span></label>
                                        <input type="text" id="address" name="address" class="form-input" placeholder="Enter address" required />
                                        <div class="error-message" id="addressError"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="city" class="form-label">City <span class="text-red-600">*</span></label>
                                        <input type="text" id="city" name="city" class="form-input" placeholder="Enter city" required />
                                        <div class="error-message" id="cityError"></div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                                    <div class="form-group">
                                        <label for="region" class="form-label">Region <span class="text-red-600">*</span></label>
                                        <select id="region" name="region" class="form-input" required>
                                            <option value="">Select region</option>
                                            <option value="chui">Chui</option>
                                            <option value="osh">Osh</option>
                                            <option value="jalalabad">Jalal-Abad</option>
                                            <option value="batken">Batken</option>
                                            <option value="narhan">Naryn</option>
                                            <option value="talas">Talas</option>
                                            <option value="issyk_kul">Issyk-Kul</option>
                                        </select>
                                        <div class="error-message" id="regionError"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="postalCode" class="form-label">Postal Code <span class="text-red-600">*</span></label>
                                        <input
                                            type="text"
                                            id="postalCode"
                                            name="postalCode"
                                            class="form-input"
                                            placeholder="Enter postal code"
                                            required
                                        />
                                        <div class="error-message" id="postalCodeError"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="country" class="form-label">Country <span class="text-red-600">*</span></label>
                                        <select id="country" name="country" class="form-input" required>
                                            <option value="">Select country</option>
                                            <option value="kg">Kyrgyzstan</option>
                                            <option value="kz">Kazakhstan</option>
                                            <option value="uz">Uzbekistan</option>
                                            <option value="cn">China</option>
                                            <option value="ru">Russia</option>
                                        </select>
                                        <div class="error-message" id="countryError"></div>
                                    </div>
                                </div>

                                <!-- Notes -->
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

                                <!-- Order Summary -->
                                <div class="mt-6 md:col-span-2">
                                    <h3 class="mb-4 text-lg font-medium text-gray-900">Order Summary</h3>
                                    <div class="rounded-lg bg-gray-50 p-4">
                                        <div class="mb-2 flex justify-between">
                                            <span class="text-gray-600">Plan:</span>
                                            <span class="font-medium" id="summaryPlan">Premium Subscription - $30/month</span>
                                        </div>
                                        <div class="mb-2 flex justify-between">
                                            <span class="text-gray-600">Billing Cycle:</span>
                                            <span class="font-medium">Monthly</span>
                                        </div>
                                        <div class="mb-2 flex justify-between">
                                            <span class="text-gray-600">Payment Method:</span>
                                            <span class="font-medium" id="summaryPayment">Credit/Debit Card</span>
                                        </div>
                                        <div class="my-2 border-t border-gray-200"></div>
                                        <div class="flex justify-between font-bold">
                                            <span>Total:</span>
                                            <span class="text-primary-red" id="summaryTotal">$30.00 USD</span>
                                        </div>
                                    </div>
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
                                        Complete Payment
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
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
