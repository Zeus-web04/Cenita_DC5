<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

defineOptions({ layout: AuthenticatedLayout })

const props = defineProps({
  recent: Array,
  popular: Array,
  budget: Array,
})

const getImage = (img) => {
  if (!img) return '/placeholder.jpg'
  if (img.startsWith('http')) return img
  return '/storage/' + img
}

/* -----------------------------
   🔎 SEARCH FUNCTIONALITY
------------------------------ */
const search = ref('')

const filterItems = (items) => {
  if (!search.value) return items
  return items.filter(item =>
    item.title?.toLowerCase().includes(search.value.toLowerCase())
  )
}

const filteredRecent = computed(() => filterItems(props.recent))
const filteredPopular = computed(() => filterItems(props.popular))
const filteredBudget = computed(() => filterItems(props.budget))

/* -----------------------------
   🎯 SCROLL FUNCTION
------------------------------ */
const scrollToListings = () => {
  const el = document.getElementById('listings')
  if (el) el.scrollIntoView({ behavior: 'smooth' })
}
</script>

<template>
  <Head title="Explore" />

  <div class="space-y-12">

    <!-- 🌈 HERO (COLORFUL MARKETPLACE PRO VERSION) -->
<section class="relative overflow-hidden rounded-3xl border border-slate-200 shadow-sm p-12">

  <!-- 🌈 MAIN GRADIENT BACKGROUND -->
  <div class="absolute inset-0 bg-gradient-to-br from-sky-100 via-white to-purple-100"></div>

  <!-- ✨ FLOATING COLOR BLOBS -->
  <div class="absolute -top-24 -right-24 w-80 h-80 bg-sky-400/20 rounded-full blur-3xl"></div>
  <div class="absolute top-10 left-10 w-72 h-72 bg-purple-400/20 rounded-full blur-3xl"></div>
  <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-pink-400/20 rounded-full blur-3xl"></div>

  <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-10">

    <!-- LEFT CONTENT -->
    <div class="max-w-2xl">

      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/70 backdrop-blur border border-white/40 text-slate-700 text-xs font-medium shadow-sm">
        ✨ Live Marketplace
      </div>

      <h1 class="mt-4 text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
        Explore <span class="text-indigo-600">Marketplace</span>
      </h1>

      <p class="mt-4 text-slate-700 text-lg leading-relaxed">
        Discover trending vehicles, fresh listings, and the best deals curated just for you.
        Experience a colorful, modern, and fast marketplace built for you.
      </p>

      <!-- 🔎 SEARCH -->
      <div class="mt-6 flex gap-2">
        <input
          v-model="search"
          type="text"
          placeholder="Search listings..."
          class="w-full px-4 py-3 rounded-xl border border-white/60 bg-white/70 backdrop-blur focus:ring-2 focus:ring-indigo-500 focus:outline-none"
        />

        <button
          @click="scrollToListings"
          class="px-6 py-3 rounded-xl bg-indigo-600 text-white font-medium hover:bg-indigo-700 transition shadow-md"
        >
          Search
        </button>
      </div>

      <!-- 📊 STATS -->
      <div class="mt-6 flex flex-wrap gap-4">

        <div class="px-4 py-2 bg-white/70 backdrop-blur border border-white/50 rounded-xl shadow-sm">
          <p class="font-bold text-slate-900">{{ recent.length }}</p>
          <p class="text-xs text-slate-600">Recent Listings</p>
        </div>

        <div class="px-4 py-2 bg-white/70 backdrop-blur border border-white/50 rounded-xl shadow-sm">
          <p class="font-bold text-slate-900">{{ popular.length }}</p>
          <p class="text-xs text-slate-600">Trending</p>
        </div>

        <div class="px-4 py-2 bg-white/70 backdrop-blur border border-white/50 rounded-xl shadow-sm">
          <p class="font-bold text-slate-900">{{ budget.length }}</p>
          <p class="text-xs text-slate-600">Budget Deals</p>
        </div>

      </div>
    </div>

    <!-- RIGHT CARD -->
    <div class="w-full md:w-80">

      <div v-if="popular?.length"
           class="bg-white/80 backdrop-blur border border-white/50 rounded-2xl shadow-md p-5 hover:shadow-xl transition">

        <div class="text-sm text-slate-600 mb-2">
          🔥 Trending Now
        </div>

        <div class="h-36 rounded-xl bg-gradient-to-br from-indigo-100 via-sky-100 to-purple-100 flex items-center justify-center overflow-hidden">
          <img
            :src="getImage(popular[0].image)"
            class="max-h-full max-w-full object-contain"
          />
        </div>

        <div class="mt-4">
          <p class="font-semibold text-slate-900">
            {{ popular[0].title }}
          </p>
          <p class="text-sm text-slate-600">
            ₱ {{ popular[0].price }}
          </p>
        </div>

        <button
          @click="scrollToListings"
          class="mt-4 w-full py-2 rounded-xl bg-indigo-600 text-white font-medium hover:bg-indigo-700 transition"
        >
          View Listings
        </button>

      </div>

    </div>

  </div>
</section>


    <!-- 🆕 RECENT -->
    <section id="listings">

      <h2 class="text-xl font-semibold text-slate-800 mb-5">🆕 Recently Added</h2>

      <div class="grid md:grid-cols-3 gap-6">
        <div
          v-for="item in filteredRecent"
          :key="item.id"
          class="group bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition"
        >
          <div class="h-48 w-full bg-white flex items-center justify-center">
            <img
              :src="getImage(item.image)"
              class="max-h-full max-w-full object-contain group-hover:scale-105 transition"
            />
          </div>

          <div class="p-4">
            <h3 class="font-semibold group-hover:text-sky-600">
              {{ item.title }}
            </h3>
            <p class="text-slate-500 text-sm mt-1">₱ {{ item.price }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ⭐ POPULAR -->
    <section>
      <h2 class="text-xl font-semibold text-slate-800 mb-5">⭐ Popular Listings</h2>

      <div class="grid md:grid-cols-3 gap-6">
        <div
          v-for="item in filteredPopular"
          :key="item.id"
          class="group bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition"
        >
          <div class="h-48 w-full bg-white flex items-center justify-center">
            <img
              :src="getImage(item.image)"
              class="max-h-full max-w-full object-contain group-hover:scale-105 transition"
            />
          </div>

          <div class="p-4">
            <h3 class="font-semibold group-hover:text-sky-600">
              {{ item.title }}
            </h3>
            <p class="text-slate-500 text-sm mt-1">₱ {{ item.price }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 💸 BUDGET -->
    <section>
      <h2 class="text-xl font-semibold text-slate-800 mb-5">💸 Budget Finds</h2>

      <div class="grid md:grid-cols-3 gap-6">
        <div
          v-for="item in filteredBudget"
          :key="item.id"
          class="group bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition"
        >
          <div class="h-48 w-full bg-white flex items-center justify-center">
            <img
              :src="getImage(item.image)"
              class="max-h-full max-w-full object-contain group-hover:scale-105 transition"
            />
          </div>

          <div class="p-4">
            <h3 class="font-semibold group-hover:text-sky-600">
              {{ item.title }}
            </h3>
            <p class="text-slate-500 text-sm mt-1">₱ {{ item.price }}</p>
          </div>
        </div>
      </div>
    </section>

  </div>
</template>
