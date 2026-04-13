<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

defineOptions({ layout: AuthenticatedLayout })

const props = defineProps({
  listings: { type: Array, default: () => [] },
  filters: { type: Object, default: () => ({}) }
})

const page = usePage()
const currentUserId = computed(() => page.props.auth?.user?.id ?? null)
const isAdmin = computed(() => page.props.auth?.user?.email === 'admin@example.com')
const canManage = (listing) => isAdmin.value || Number(listing.user_id) === Number(currentUserId.value)

const formatPrice = (value) =>
  Number(value || 0).toLocaleString('en-PH', {
    style: 'currency',
    currency: 'PHP',
    maximumFractionDigits: 2
  })

const search = (e) => {
  router.get('/listings', {
    search: e.target.value,
    category: props.filters?.category || ''
  }, { preserveState: true, replace: true })
}

const filterCategory = (category) => {
  router.get('/listings', {
    search: props.filters?.search || '',
    category
  }, { preserveState: true, replace: true })
}

const deleteItem = (id) => {
  if (confirm('Delete this item?')) router.delete(`/listings/${id}`)
}
</script>

<template>
  <Head title="Marketplace Listings" />

  <!-- 🌈 GLOBAL BACKGROUND -->
  <div class="min-h-screen bg-gradient-to-br from-slate-100 via-sky-100 to-purple-100 p-4 md:p-8 space-y-10">

    <!-- 🔥 HERO -->
    <section class="relative overflow-hidden rounded-3xl p-8 shadow-2xl bg-gradient-to-r from-sky-600 via-indigo-600 to-purple-600 text-white">

      <div class="absolute -top-20 -right-20 w-72 h-72 bg-white/20 rounded-full blur-3xl"></div>
      <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-pink-400/20 rounded-full blur-3xl"></div>

      <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
          <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight">
            🚗 Marketplace
          </h1>
          <p class="mt-3 text-white/90 text-lg">
            Buy and sell cars & motorcycles with style.
          </p>
        </div>

        <Link
          href="/listings/create"
          class="bg-white text-sky-700 px-6 py-3 rounded-xl font-bold shadow-lg hover:scale-105 transition"
        >
          + Post Listing
        </Link>
      </div>

      <!-- SEARCH -->
      <div class="mt-8 max-w-2xl">
        <input
          type="text"
          placeholder="Search vehicles..."
          :value="props.filters?.search || ''"
          @input="search"
          class="w-full px-5 py-4 rounded-2xl bg-white text-slate-800 border border-white/30 shadow-lg placeholder-slate-400 outline-none transition focus:ring-0 focus:border-white/40 focus:shadow-xl"
        />

        <!-- FILTERS -->
        <div class="mt-4 flex flex-wrap gap-3">
          <button
            @click="filterCategory('')"
            :class="!props.filters?.category
              ? 'bg-white text-slate-900'
              : 'bg-white/20 text-white hover:bg-white/30'"
            class="px-4 py-2 rounded-full text-sm font-semibold transition backdrop-blur"
          >
            All
          </button>

          <button
            @click="filterCategory('motors')"
            :class="props.filters?.category === 'motors'
              ? 'bg-white text-slate-900'
              : 'bg-white/20 text-white hover:bg-white/30'"
            class="px-4 py-2 rounded-full text-sm font-semibold transition backdrop-blur"
          >
            🏍 Motors
          </button>

          <button
            @click="filterCategory('cars')"
            :class="props.filters?.category === 'cars'
              ? 'bg-white text-slate-900'
              : 'bg-white/20 text-white hover:bg-white/30'"
            class="px-4 py-2 rounded-full text-sm font-semibold transition backdrop-blur"
          >
            🚘 Cars
          </button>
        </div>
      </div>
    </section>

    <!-- 🚀 LISTINGS -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8">

      <article
        v-for="item in props.listings"
        :key="item.id"
        class="group relative rounded-3xl overflow-hidden bg-white/70 backdrop-blur-xl border border-white/40 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition duration-300 flex flex-col"
      >
        <!-- ✅ FIXED IMAGE (MATCHED WHITE) -->
        <div class="relative h-56 flex items-center justify-center bg-white overflow-hidden border-b border-slate-100">
          <img
            v-if="item.image"
            :src="`/storage/${item.image}`"
            class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500"
          />

          <div class="absolute top-3 left-3 bg-black/70 text-white text-xs px-3 py-1 rounded-full uppercase">
            {{ item.category }}
          </div>
        </div>

        <!-- CONTENT -->
        <div class="p-5 flex flex-col flex-1">
          <p class="text-xs text-slate-500">
            {{ item.user?.name || 'Seller' }}
          </p>

          <h2 class="mt-1 text-lg font-bold text-slate-900 line-clamp-1">
            {{ item.title }}
          </h2>

          <p class="mt-2 text-slate-600 text-sm line-clamp-2">
            {{ item.description }}
          </p>

          <div class="mt-auto">
            <p class="mt-4 text-2xl font-extrabold text-emerald-600">
              {{ formatPrice(item.price) }}
            </p>

            <div class="mt-4 flex gap-2">
              <Link
                :href="`/listings/${item.id}`"
                class="flex-1 h-10 flex items-center justify-center bg-slate-900 text-white rounded-lg hover:bg-black transition"
              >
                View
              </Link>

              <Link
                v-if="canManage(item)"
                :href="`/listings/${item.id}/edit`"
                class="h-10 px-3 flex items-center justify-center bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition"
              >
                Edit
              </Link>

              <button
                v-if="canManage(item)"
                @click="deleteItem(item.id)"
                class="h-10 px-3 flex items-center justify-center bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition"
              >
                Delete
              </button>
            </div>
          </div>
        </div>
      </article>

    </section>

    <!-- EMPTY -->
    <section v-if="!props.listings.length"
      class="text-center py-20 text-slate-600">
      <p class="text-3xl font-bold">😕 No listings found</p>
      <p class="mt-2">Try another search or category</p>
    </section>

  </div>
</template>
