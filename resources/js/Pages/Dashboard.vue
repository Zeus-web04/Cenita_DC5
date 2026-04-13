<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'

defineProps({
  myListingsCount: { type: Number, default: 0 },
  marketRecentCount: { type: Number, default: 0 },
  myRecentListings: { type: Array, default: () => [] }
})

const formatPrice = (value) =>
  Number(value || 0).toLocaleString('en-PH', {
    style: 'currency',
    currency: 'PHP',
    maximumFractionDigits: 2
  })

const deleteItem = (id) => {
  if (confirm('Delete this item?')) router.delete(`/listings/${id}`)
}
</script>

<template>
  <Head title="Seller Dashboard" />

  <AuthenticatedLayout>
    <!-- HEADER -->
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">
            Seller Dashboard 🚀
          </h2>
          <p class="text-slate-500 text-sm mt-1">
            Manage your listings and track your activity
          </p>
        </div>

        <Link
          href="/listings/create"
          class="px-6 py-3 rounded-xl bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white font-semibold shadow-lg hover:scale-105 transition"
        >
          + New Listing
        </Link>
      </div>
    </template>

    <!-- MAIN -->
    <div class="space-y-8">

      <!-- STATS -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- CARD 1 -->
        <div class="relative group overflow-hidden rounded-2xl p-6 bg-white/70 backdrop-blur-xl shadow-xl border border-white/40">
          <div class="absolute inset-0 bg-gradient-to-br from-cyan-400/10 to-blue-500/10 opacity-0 group-hover:opacity-100 transition"></div>

          <p class="text-sm text-slate-500">My Active Listings</p>
          <p class="text-4xl font-black text-slate-900 mt-2">
            {{ myListingsCount }}
          </p>

          <div class="mt-4 h-1 w-16 bg-gradient-to-r from-cyan-400 to-blue-500 rounded-full"></div>
        </div>

        <!-- CARD 2 -->
        <div class="relative group overflow-hidden rounded-2xl p-6 bg-white/70 backdrop-blur-xl shadow-xl border border-white/40">
          <div class="absolute inset-0 bg-gradient-to-br from-emerald-400/10 to-green-500/10 opacity-0 group-hover:opacity-100 transition"></div>

          <p class="text-sm text-slate-500">New Listings Today</p>
          <p class="text-4xl font-black text-slate-900 mt-2">
            {{ marketRecentCount }}
          </p>

          <div class="mt-4 h-1 w-16 bg-gradient-to-r from-emerald-400 to-green-500 rounded-full"></div>
        </div>

        <!-- CARD 3 -->
        <div class="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white shadow-2xl flex flex-col justify-between">
          <div>
            <p class="text-sm opacity-80">Quick Action</p>
            <p class="text-xl font-bold mt-1">Post a new item</p>
          </div>

          <Link
            href="/listings/create"
            class="mt-4 inline-block px-5 py-2 bg-white text-indigo-600 rounded-lg font-semibold hover:bg-slate-100 transition"
          >
            Sell Now
          </Link>
        </div>

      </div>

      <!-- LISTINGS SECTION -->
      <div class="relative rounded-2xl p-6 bg-white/70 backdrop-blur-xl shadow-xl border border-white/40">

        <!-- HEADER -->
        <div class="flex items-center justify-between mb-6">
          <div>
            <h3 class="text-2xl font-bold text-slate-900">
              My Recent Listings
            </h3>
            <p class="text-sm text-slate-500">
              Your latest marketplace activity
            </p>
          </div>

          <Link
            href="/listings"
            class="text-indigo-600 font-semibold hover:underline"
          >
            View All →
          </Link>
        </div>

        <!-- LIST -->
        <div v-if="myRecentListings.length" class="space-y-4">

          <div
            v-for="item in myRecentListings"
            :key="item.id"
            class="group relative overflow-hidden rounded-xl border border-slate-200 bg-white p-4 flex items-center justify-between gap-4 shadow-sm hover:shadow-xl transition"
          >
            <!-- glow effect -->
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/0 via-indigo-500/5 to-indigo-500/0 opacity-0 group-hover:opacity-100 transition"></div>

            <!-- INFO -->
            <div class="min-w-0 flex-1 relative z-10">
              <p class="font-bold text-slate-900 text-lg">
                {{ item.title }}
              </p>

              <p class="mt-1 text-xs font-bold uppercase tracking-wider text-indigo-600">
                {{ item.category }}
              </p>

              <p class="text-sm text-slate-500 line-clamp-1 mt-1">
                {{ item.description }}
              </p>
            </div>

            <!-- ACTIONS -->
            <div class="flex items-center gap-3 relative z-10">

              <p class="font-extrabold text-emerald-500 text-lg">
                {{ formatPrice(item.price) }}
              </p>

              <Link
                :href="`/listings/${item.id}/edit`"
                class="px-4 py-2 rounded-lg bg-amber-500 text-white font-semibold hover:bg-amber-600 hover:scale-105 transition"
              >
                Edit
              </Link>

              <button
                @click="deleteItem(item.id)"
                class="px-4 py-2 rounded-lg bg-rose-600 text-white font-semibold hover:bg-rose-700 hover:scale-105 transition"
              >
                Delete
              </button>

            </div>
          </div>

        </div>

        <!-- EMPTY STATE -->
        <div v-else class="text-center py-12">
          <p class="text-slate-500 text-lg">
            No listings yet.
          </p>
          <p class="text-sm text-slate-400 mb-4">
            Start selling and grow your marketplace presence.
          </p>

          <Link
            href="/listings/create"
            class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition"
          >
            Create First Listing
          </Link>
        </div>

      </div>

    </div>
  </AuthenticatedLayout>
</template>
