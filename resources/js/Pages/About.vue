<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'

defineOptions({ layout: AuthenticatedLayout })
</script>

<template>
  <Head title="About" />

  <!-- 🌈 BACKGROUND -->
  <div class="min-h-screen bg-gradient-to-br from-slate-100 via-sky-100 to-purple-100 p-4 md:p-8 space-y-10">

    <!-- 🔥 HERO -->
    <section class="relative overflow-hidden rounded-3xl p-10 shadow-2xl bg-gradient-to-r from-indigo-600 via-sky-600 to-purple-600 text-white">

      <!-- glow effects -->
      <div class="absolute -top-20 -right-20 w-72 h-72 bg-white/20 rounded-full blur-3xl"></div>
      <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-pink-400/20 rounded-full blur-3xl"></div>

      <div class="relative z-10">
        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight">
          About This Marketplace
        </h1>

        <p class="mt-4 text-white/90 text-lg max-w-2xl leading-relaxed">
          A modern platform designed to help people buy and sell pre-owned vehicles
          quickly, safely, and confidently — focusing on motorcycles and cars.
        </p>

        <!-- 👤 AUTHOR -->
        <div class="mt-6 inline-block bg-white/20 backdrop-blur px-5 py-2 rounded-xl text-sm font-semibold">
          Built by <span class="font-bold">Zeus Gyro M. Cenita</span>
        </div>
      </div>
    </section>

    <!-- 🚀 FEATURES -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">

      <!-- CARD 1 -->
      <div class="group bg-white/70 backdrop-blur-xl border border-white/40 rounded-3xl p-6 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition duration-300">
        <div class="text-4xl">✅</div>
        <h2 class="mt-4 text-xl font-bold text-slate-900">
          Trusted Listings
        </h2>
        <p class="text-slate-600 mt-2 text-sm leading-relaxed">
          Clear details, transparent pricing, and direct buyer-seller communication
          to ensure safe and reliable transactions.
        </p>
      </div>

      <!-- CARD 2 -->
      <div class="group bg-white/70 backdrop-blur-xl border border-white/40 rounded-3xl p-6 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition duration-300">
        <div class="text-4xl">💸</div>
        <h2 class="mt-4 text-xl font-bold text-slate-900">
          Offer System
        </h2>
        <p class="text-slate-600 mt-2 text-sm leading-relaxed">
          Negotiate fairly using our built-in offer system with real-time updates
          and clear status tracking.
        </p>
      </div>

      <!-- CARD 3 -->
      <div class="group bg-white/70 backdrop-blur-xl border border-white/40 rounded-3xl p-6 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition duration-300">
        <div class="text-4xl">💬</div>
        <h2 class="mt-4 text-xl font-bold text-slate-900">
          In-App Chat
        </h2>
        <p class="text-slate-600 mt-2 text-sm leading-relaxed">
          Connect instantly with buyers and sellers before making decisions,
          all within the platform.
        </p>
      </div>

    </section>

    <!-- 💡 EXTRA SECTION (OPTIONAL BUT NICE) -->
    <section class="bg-white/70 backdrop-blur-xl border border-white/40 rounded-3xl p-8 shadow-xl text-center">
      <h2 class="text-2xl font-bold text-slate-900">
        Why This Platform?
      </h2>

      <p class="mt-3 text-slate-600 max-w-2xl mx-auto leading-relaxed">
        This marketplace was built to simplify the buying and selling experience
        for vehicles by combining modern UI, real-time communication, and a clean,
        user-friendly interface.
      </p>
    </section>

  </div>
</template>
