<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineOptions({ layout: AuthenticatedLayout })

const props = defineProps({
  mySentOffers: { type: Array, default: () => [] },
  myReceivedOffers: { type: Array, default: () => [] }
})

const formatPrice = (value) =>
  Number(value || 0).toLocaleString('en-PH', {
    style: 'currency',
    currency: 'PHP',
    maximumFractionDigits: 2
  })
</script>

<template>
  <Head title="My Offers" />

  <!-- 🌈 BACKGROUND -->
  <div class="min-h-screen bg-gradient-to-br from-slate-100 via-sky-100 to-purple-100 p-4 md:p-8 space-y-10">

    <!-- 🔥 HERO -->
    <section class="relative overflow-hidden rounded-3xl p-8 shadow-2xl bg-gradient-to-r from-emerald-500 via-sky-600 to-indigo-600 text-white">

      <!-- glow -->
      <div class="absolute -top-20 -right-20 w-72 h-72 bg-white/20 rounded-full blur-3xl"></div>
      <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-pink-400/20 rounded-full blur-3xl"></div>

      <div class="relative z-10">
        <h1 class="text-4xl md:text-5xl font-extrabold">
          💸 My Offers
        </h1>
        <p class="mt-3 text-white/90 text-lg">
          Track everything you’ve sent and received in one place.
        </p>
      </div>
    </section>

    <!-- 🧾 OFFERS GRID -->
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-8">

      <!-- 📤 SENT OFFERS -->
      <div class="bg-white/70 backdrop-blur-xl border border-white/40 rounded-3xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-slate-900 mb-5 flex items-center gap-2">
          📤 Offers I Sent
        </h2>

        <div v-if="props.mySentOffers.length" class="space-y-4">
          <div
            v-for="offer in props.mySentOffers"
            :key="offer.id"
            class="group rounded-2xl border border-slate-200 p-4 bg-white hover:shadow-lg hover:-translate-y-1 transition duration-300"
          >
            <div class="flex items-center justify-between">
              <Link
                :href="`/listings/${offer.listing_id}`"
                class="font-semibold text-slate-900 hover:text-sky-600 transition"
              >
                {{ offer.listing?.title || 'Listing' }}
              </Link>

              <span
                class="text-xs px-2 py-1 rounded-full capitalize font-semibold"
                :class="{
                  'bg-yellow-100 text-yellow-700': offer.status === 'pending',
                  'bg-emerald-100 text-emerald-700': offer.status === 'accepted',
                  'bg-rose-100 text-rose-700': offer.status === 'rejected'
                }"
              >
                {{ offer.status }}
              </span>
            </div>

            <p class="text-sm text-slate-500 mt-1">
              Category: {{ offer.listing?.category || '-' }}
            </p>

            <p class="text-lg font-extrabold text-emerald-600 mt-2">
              {{ formatPrice(offer.amount) }}
            </p>
          </div>
        </div>

        <p v-else class="text-slate-500 text-center py-10">
          😕 No sent offers yet.
        </p>
      </div>

      <!-- 📥 RECEIVED OFFERS -->
      <div class="bg-white/70 backdrop-blur-xl border border-white/40 rounded-3xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-slate-900 mb-5 flex items-center gap-2">
          📥 Offers I Received
        </h2>

        <div v-if="props.myReceivedOffers.length" class="space-y-4">
          <div
            v-for="offer in props.myReceivedOffers"
            :key="offer.id"
            class="group rounded-2xl border border-slate-200 p-4 bg-white hover:shadow-lg hover:-translate-y-1 transition duration-300"
          >
            <div class="flex items-center justify-between">
              <Link
                :href="`/listings/${offer.listing_id}`"
                class="font-semibold text-slate-900 hover:text-sky-600 transition"
              >
                {{ offer.listing?.title || 'Listing' }}
              </Link>

              <span
                class="text-xs px-2 py-1 rounded-full capitalize font-semibold"
                :class="{
                  'bg-yellow-100 text-yellow-700': offer.status === 'pending',
                  'bg-emerald-100 text-emerald-700': offer.status === 'accepted',
                  'bg-rose-100 text-rose-700': offer.status === 'rejected'
                }"
              >
                {{ offer.status }}
              </span>
            </div>

            <p class="text-sm text-slate-500 mt-1">
              Buyer: {{ offer.buyer?.name || 'User' }}
            </p>

            <p class="text-sm text-slate-500">
              Category: {{ offer.listing?.category || '-' }}
            </p>

            <p class="text-lg font-extrabold text-emerald-600 mt-2">
              {{ formatPrice(offer.amount) }}
            </p>
          </div>
        </div>

        <p v-else class="text-slate-500 text-center py-10">
          😕 No received offers yet.
        </p>
      </div>

    </section>

  </div>
</template>
