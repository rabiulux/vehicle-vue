<script setup>
    import { Link } from '@inertiajs/vue3';
</script>

<template>
    <nav class="sticky top-0 z-50 bg-white shadow-lg">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center">
                    <span class="text-primary-red text-2xl font-bold">
                        <!-- <img src="{{asset('images/logo.webp')}}" -->
                        Logo
                    </span>
                </div>

                <!-- Menu Items -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <Link href="/about" class="hover:text-primary-red px-3 py-2 text-sm font-medium text-gray-700">About</Link>
                        <Link href="/features" class="hover:text-primary-red px-3 py-2 text-sm font-medium text-gray-700">Features</Link>
                        <Link href="/pricing" class="hover:text-primary-red px-3 py-2 text-sm font-medium text-gray-700">Pricing</Link>
                        <Link href="/contact" class="hover:text-primary-red px-3 py-2 text-sm font-medium text-gray-700">Contact</Link>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="hidden md:block">
                    <div class="ml-4 flex items-center space-x-4">
                        <Link href="/login" class="hover:text-primary-red px-4 py-2 text-sm font-medium text-gray-700">Login</Link>
                        <Link
                            href="/register"
                            class="bg-primary-red hover:bg-primary-dark rounded-lg px-6 py-2 text-sm font-medium text-white transition duration-300"
                            >Register</Link
                        >
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button type="button" class="hover:text-primary-red text-gray-700">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <slot />

    <!-- Footer -->
    <footer class="bg-gray-900 py-12 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-4">
                <!-- Logo -->
                <div class="md:col-span-2">
                    <div class="mb-4 flex items-center">
                        <i class="fas fa-car text-primary-red mr-2 text-2xl"></i>
                        <span class="text-xl font-bold">KyrgyzDrive</span>
                    </div>
                    <p class="mb-4 text-gray-400">Kyrgyzstan's leading platform for vehicle rental, leasing, and installment services.</p>
                    <!-- Social Media -->
                    <div class="flex space-x-4">
                        <Link href="#" class="text-gray-400 transition duration-300 hover:text-white">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </Link>
                        <Link href="#" class="text-gray-400 transition duration-300 hover:text-white">
                            <i class="fab fa-twitter text-lg"></i>
                        </Link>
                        <Link href="#" class="text-gray-400 transition duration-300 hover:text-white">
                            <i class="fab fa-instagram text-lg"></i>
                        </Link>
                        <Link href="#" class="text-gray-400 transition duration-300 hover:text-white">
                            <i class="fab fa-linkedin-in text-lg"></i>
                        </Link>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div>
                    <h3 class="mb-4 text-lg font-semibold">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><Link href="#about" class="text-gray-400 transition duration-300 hover:text-white">About Us</Link></li>
                        <li><Link href="#features" class="text-gray-400 transition duration-300 hover:text-white">Features</Link></li>
                        <li><Link href="#pricing" class="text-gray-400 transition duration-300 hover:text-white">Pricing</Link></li>
                        <li><Link href="#contact" class="text-gray-400 transition duration-300 hover:text-white">Contact</Link></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="mb-4 text-lg font-semibold">Contact Us</h3>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            <span class="text-gray-400">Bishkek, Kyrgyzstan</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-2"></i>
                            <span class="text-gray-400">+996 555 123 456</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-2"></i>
                            <span class="text-gray-400">info@kyrgyzdrive.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2024 KyrgyzDrive. All rights reserved.</p>
            </div>
        </div>
    </footer>
</template>
