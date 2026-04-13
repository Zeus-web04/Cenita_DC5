<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineOptions({
  layout: AuthenticatedLayout
})

const props = defineProps({
  featuredListings: { type: Array, default: () => [] },
  latestListings: { type: Array, default: () => [] }
})

const formatPrice = (value) =>
  Number(value || 0).toLocaleString('en-PH', {
    style: 'currency',
    currency: 'PHP',
    maximumFractionDigits: 2
  })
</script>

<template>
  <Head title="Second-Hand Marketplace">
    <meta name="description" content="Shop and sell quality pre-owned items in one trusted marketplace." />
  </Head>

  <div class="space-y-8">
    <section class="market-card overflow-hidden">
      <div class="bg-gradient-to-br from-cyan-600 via-sky-700 to-blue-800 px-8 py-14 text-white relative">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,.2),transparent_40%)]"></div>
        <div class="relative">
          <p class="text-sm uppercase tracking-[0.2em] text-cyan-100">Community Marketplace</p>
          <h1 class="mt-3 text-4xl md:text-5xl font-extrabold max-w-3xl">Find great second-hand deals, close to home.</h1>
          <p class="mt-4 max-w-2xl text-cyan-100 text-lg">
            Browse verified listings, message sellers directly, and make offers in one clean marketplace.
          </p>
          <div class="mt-8 flex flex-wrap gap-3">
            <Link href="/listings" class="market-btn bg-white text-sky-700 hover:bg-cyan-50">Explore Listings</Link>
            <Link href="/listings/create" class="market-btn border border-white/70 text-white hover:bg-white/10">Start Selling</Link>
          </div>
        </div>
      </div>
    </section>

    <section class="market-card p-6">
      <div class="flex items-center justify-between mb-5">
        <h2 class="text-2xl font-bold text-slate-900">Featured Picks</h2>
        <Link href="/listings" class="text-sky-700 font-semibold hover:underline">View all</Link>
      </div>
      <div v-if="props.featuredListings.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <Link
          v-for="item in props.featuredListings"
          :key="item.id"
          :href="`/listings/${item.id}`"
          class="rounded-2xl border border-slate-200 bg-white shadow-sm hover:shadow-xl hover:-translate-y-0.5 transition overflow-hidden"
        >
          <img v-if="item.image" :src="`/storage/${item.image}`" class="h-48 w-full object-cover" alt="Listing image" />
          <div class="p-4">
            <p class="text-lg font-semibold text-slate-900 line-clamp-1">{{ item.title }}</p>
            <p class="text-sm text-slate-500 mt-1 line-clamp-2">{{ item.description }}</p>
            <div class="mt-4 flex items-center justify-between">
              <p class="font-bold text-emerald-600">{{ formatPrice(item.price) }}</p>
              <p class="text-xs text-slate-500">{{ item.user?.name || 'Seller' }}</p>
            </div>
          </div>
        </Link>
      </div>
      <p v-else class="text-slate-500">No featured items yet.</p>
    </section>

    <section class="market-card p-6">
      <h2 class="text-2xl font-bold text-slate-900 mb-5">Fresh Listings</h2>
      <div class="divide-y divide-slate-200">
        <Link
          v-for="item in props.latestListings"
          :key="item.id"
          :href="`/listings/${item.id}`"
          class="flex items-center justify-between py-3 hover:bg-slate-50 px-3 rounded-lg transition"
        >
          <div>
            <p class="font-semibold text-slate-900">{{ item.title }}</p>
            <p class="text-sm text-slate-500">{{ item.user?.name || 'Seller' }}</p>
          </div>
          <p class="font-bold text-emerald-600">{{ formatPrice(item.price) }}</p>
        </Link>
      </div>
    </section>
  </div>
</template>
