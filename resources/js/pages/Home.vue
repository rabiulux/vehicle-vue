<script setup>

import TopnavLayout from '@/layouts/TopnavLayout.vue';

</script>

<template lang="">



    <TopnavLayout>
        <section class="relative h-screen bg-cover bg-center" style="background-image: url('{{ asset('images/parking2.jpg') }}');">
            <div class="bg-opacity-50 absolute inset-0 bg-black"></div>
            <div class="relative mx-auto flex h-full max-w-7xl items-center px-4 sm:px-6 lg:px-8">
                <div class="text-center text-white">
                    <h1 class="mb-4 text-4xl font-bold md:text-6xl">Kyrgyzstan's First Unified Vehicle Rental Platform</h1>
                    <p class="mx-auto mb-8 max-w-3xl text-xl md:text-2xl">
                        Streamline your vehicle rental, leasing, and installment operations with our comprehensive platform. Connect with customers,
                        manage contracts, and grow your business efficiently.
                    </p>
                    <a
                        href="/register"
                        class="bg-primary-red hover:bg-primary-dark inline-block rounded-lg px-8 py-4 text-lg font-semibold text-white transition duration-300"
                    >
                        Get Started
                    </a>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section id="about" class="bg-gray-50 py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-16 text-center">
                    <h2 class="mb-4 text-3xl font-bold text-gray-900 md:text-4xl">How It Works</h2>
                    <p class="mx-auto max-w-3xl text-xl text-gray-600">Simple and efficient process to get you started in minutes</p>
                </div>

                <div class="grid gap-8 md:grid-cols-3">
                    <!-- Step 1 -->
                    <div class="rounded-lg bg-white p-8 text-center shadow-lg">
                        <div class="bg-primary-red mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full text-white">
                            <i class="fas fa-user-plus text-2xl"></i>
                        </div>
                        <h3 class="mb-4 text-xl font-semibold">Register</h3>
                        <p class="text-gray-600">Create your account and complete your business profile to get started</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="rounded-lg bg-white p-8 text-center shadow-lg">
                        <div class="bg-primary-red mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full text-white">
                            <i class="fas fa-file-contract text-2xl"></i>
                        </div>
                        <h3 class="mb-4 text-xl font-semibold">Create Contract</h3>
                        <p class="text-gray-600">Generate and customize rental, leasing, or installment contracts</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="rounded-lg bg-white p-8 text-center shadow-lg">
                        <div class="bg-primary-red mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full text-white">
                            <i class="fas fa-chart-line text-2xl"></i>
                        </div>
                        <h3 class="mb-4 text-xl font-semibold">Track & Earn</h3>
                        <p class="text-gray-600">Monitor your operations and track your earnings in real-time</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Who It's For Section -->
        <section class="bg-white py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-16 text-center">
                    <h2 class="mb-4 text-3xl font-bold text-gray-900 md:text-4xl">Who It's For</h2>
                    <p class="mx-auto max-w-3xl text-xl text-gray-600">Our platform serves various stakeholders in the vehicle industry</p>
                </div>

                <div class="grid gap-8 md:grid-cols-3">
                    <!-- Rental Companies -->
                    <div class="rounded-lg bg-gradient-to-br from-red-50 to-red-100 p-8">
                        <div class="text-center">
                            <i class="fas fa-building text-primary-red mb-4 text-4xl"></i>
                            <h3 class="mb-4 text-xl font-semibold">Rental Companies</h3>
                            <p class="text-gray-600">Manage your fleet, bookings, and customer relationships efficiently</p>
                        </div>
                    </div>

                    <!-- Leasing Providers -->
                    <div class="rounded-lg bg-gradient-to-br from-red-50 to-red-100 p-8">
                        <div class="text-center">
                            <i class="fas fa-handshake text-primary-red mb-4 text-4xl"></i>
                            <h3 class="mb-4 text-xl font-semibold">Leasing Providers</h3>
                            <p class="text-gray-600">Streamline your leasing contracts and payment tracking</p>
                        </div>
                    </div>

                    <!-- Individuals -->
                    <div class="rounded-lg bg-gradient-to-br from-red-50 to-red-100 p-8">
                        <div class="text-center">
                            <i class="fas fa-user text-primary-red mb-4 text-4xl"></i>
                            <h3 class="mb-4 text-xl font-semibold">Private Owner</h3>
                            <p class="text-gray-600">Find the best vehicle rental and leasing options in Kyrgyzstan</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section id="features" class="bg-gray-50 py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-16 text-center">
                    <h2 class="mb-4 text-3xl font-bold text-gray-900 md:text-4xl">Key Benefits</h2>
                    <p class="mx-auto max-w-3xl text-xl text-gray-600">Why choose KyrgyzDrive for your vehicle management needs</p>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <!-- Benefit 1 -->
                    <div class="flex items-start">
                        <div class="bg-primary-red flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full text-white">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="mb-2 text-lg font-semibold">Driver Ratings</h3>
                            <p class="text-gray-600">Track driver performance and reliability</p>
                        </div>
                    </div>

                    <!-- Benefit 2 -->
                    <div class="flex items-start">
                        <div class="bg-primary-red flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full text-white">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="mb-2 text-lg font-semibold">Daily Payment Logs</h3>
                            <p class="text-gray-600">Automated payment tracking and reporting</p>
                        </div>
                    </div>

                    <!-- Benefit 3 -->
                    <div class="flex items-start">
                        <div class="bg-primary-red flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full text-white">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="mb-2 text-lg font-semibold">Centralized Contracts</h3>
                            <p class="text-gray-600">Manage all contracts in one place</p>
                        </div>
                    </div>

                    <!-- Benefit 4 -->
                    <div class="flex items-start">
                        <div class="bg-primary-red flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full text-white">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="mb-2 text-lg font-semibold">Analytics Dashboard</h3>
                            <p class="text-gray-600">Real-time insights and performance metrics</p>
                        </div>
                    </div>

                    <!-- Benefit 5 -->
                    <div class="flex items-start">
                        <div class="bg-primary-red flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full text-white">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="mb-2 text-lg font-semibold">Mobile Friendly</h3>
                            <p class="text-gray-600">Manage on-the-go with our responsive platform</p>
                        </div>
                    </div>

                    <!-- Benefit 6 -->
                    <div class="flex items-start">
                        <div class="bg-primary-red flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full text-white">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="mb-2 text-lg font-semibold">Secure Platform</h3>
                            <p class="text-gray-600">Bank-level security for your data</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Models Section -->
        <section id="pricing" class="bg-white py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-16 text-center">
                    <h2 class="mb-4 text-3xl font-bold text-gray-900 md:text-4xl">Our Pricing Models</h2>
                    <p class="mx-auto max-w-3xl text-xl text-gray-600">Choose the model that works best for your business needs</p>
                </div>

                <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                    <!-- Pricing Card -->
                    <div class="flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-md">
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
                                        <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">Single access to driver records</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">No monthly commitment</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">Perfect for one-time checks</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">Quick and easy verification</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="mt-auto pt-8">
                                <a href="#" class="block w-full rounded-md bg-red-600 px-5 py-3 text-center font-medium text-white hover:bg-red-700">
                                    Pay-per-Check
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Basic Plan -->
                    <div class="flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-md">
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
                                        <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">Access to driver rating database</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">Contract tracking dashboard</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">Create and manage contracts</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-times mt-1 text-red-500"></i
                                        ><span class="ml-3 text-gray-500 line-through">Advanced reporting tools</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="mt-auto pt-8">
                                <a href="#" class="block w-full rounded-md bg-red-600 px-5 py-3 text-center font-medium text-white hover:bg-red-700">
                                    Choose Basic
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Premium Plan -->
                    <div class="relative flex flex-col overflow-hidden rounded-2xl border-0 border-red-600 bg-white shadow-lg">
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
                                        <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">All Basic features included</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">Advanced reporting tools</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">API access for integration</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-check mt-1 text-green-500"></i><span class="ml-3">Priority customer support</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="mt-auto pt-8">
                                <a href="#" class="block w-full rounded-md bg-red-600 px-5 py-3 text-center font-medium text-white hover:bg-red-700">
                                    Choose Premium
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Pricing Models Section -->

        <!-- Call to Action -->
        <section class="bg-gradient-to-r from-red-600 to-red-700 py-20 text-white">
            <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
                <h2 class="mb-6 text-3xl font-bold md:text-4xl">Ready to Transform Your Vehicle Business?</h2>
                <p class="mx-auto mb-8 max-w-3xl text-xl">
                    Join thousands of businesses and individuals using KyrgyzDrive to streamline their operations
                </p>
                <div class="flex flex-col justify-center space-y-4 sm:flex-row sm:space-y-0 sm:space-x-4">
                    <a
                        href="/register"
                        class="rounded-lg bg-white px-8 py-4 text-lg font-semibold text-red-600 transition duration-300 hover:bg-gray-100"
                    >
                        Get Started
                    </a>
                    <a
                        href="#"
                        class="rounded-lg border-2 border-white bg-transparent px-8 py-4 text-lg font-semibold transition duration-300 hover:bg-red-600"
                    >
                        Learn More
                    </a>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="bg-gray-50 py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-16 text-center">
                    <h2 class="text-3xl font-bold text-gray-900 md:text-4xl">Contact Us</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-xl text-gray-500">Have questions or need assistance? Get in touch with our team</p>
                </div>

                <div class="grid gap-8 md:grid-cols-2">
                    <!-- Contact Information -->
                    <div>
                        <div class="contact-card rounded-lg p-6">
                            <h3 class="mb-6 text-xl font-semibold text-gray-900">Get in Touch</h3>

                            <div class="space-y-6">
                                <div class="flex items-start">
                                    <div class="contact-icon bg-red-100">
                                        <i class="fas fa-map-marker-alt text-primary-red text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Address</h4>
                                        <p class="text-gray-600">42 Manas Avenue, Bishkek, Kyrgyzstan</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="contact-icon bg-red-100">
                                        <i class="fas fa-phone-alt text-primary-red text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Phone</h4>
                                        <p class="text-gray-600">+996 555 123 456</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="contact-icon bg-red-100">
                                        <i class="fas fa-envelope text-primary-red text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Email</h4>
                                        <p class="text-gray-600">info@kyrgyzdrive.com</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="contact-icon bg-red-100">
                                        <i class="fas fa-clock text-primary-red text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">Working Hours</h4>
                                        <p class="text-gray-600">Monday - Friday: 9:00 AM - 6:00 PM</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div>
                        <div class="contact-card rounded-lg bg-white p-6 shadow-md">
                            <form id="contactForm">
                                <div class="form-group">
                                    <label for="name" class="form-label">Full Name <span class="text-red-600">*</span></label>
                                    <input type="text" id="name" name="name" class="form-input" placeholder="Your full name" required />
                                    <div class="error-message" id="nameError"></div>
                                </div>

                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="form-group">
                                        <label for="email" class="form-label">Email Address <span class="text-red-600">*</span></label>
                                        <input type="email" id="email" name="email" class="form-input" placeholder="Your email address" required />
                                        <div class="error-message" id="emailError"></div>
                                    </div>

                                    <div class="form-group">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" id="phone" name="phone" class="form-input" placeholder="+996 XXX XXX XXX" />
                                        <div class="error-message" id="phoneError"></div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="message" class="form-label">Message <span class="text-red-600">*</span></label>
                                    <textarea id="message" name="message" rows="5" class="form-input" placeholder="Your message" required></textarea>
                                    <div class="error-message" id="messageError"></div>
                                </div>
                                <button
                                    type="submit"
                                    class="bg-primary-red hover:bg-primary-dark w-full rounded-lg px-6 py-3 font-semibold text-white transition duration-300"
                                >
                                    Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </TopnavLayout>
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
            border: 1px solid #D1D5DB;
            border-radius: 0.375rem;
            transition: border-color 0.15s ease-in-out;
        }

        .form-input:focus {
            outline: none;
            border-color: #DC2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }
    </style>
