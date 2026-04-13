<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

defineOptions({ layout: AuthenticatedLayout })

const props = defineProps({
  listing: { type: Object, required: true },
  relatedListings: { type: Array, default: () => [] },
  isFavorited: { type: Boolean, default: false },
  conversationId: { type: Number, default: null },
  myOffers: { type: Array, default: () => [] },
  receivedOffers: { type: Array, default: () => [] }
})

const page = usePage()
const currentUserId = computed(() => page.props.auth?.user?.id ?? null)
const isOwner = computed(() => props.listing.user_id === currentUserId.value)
const isLoggedIn = computed(() => !!currentUserId.value)
const offerForm = useForm({ amount: '' })

const formatPrice = (value) =>
  Number(value || 0).toLocaleString('en-PH', {
    style: 'currency',
    currency: 'PHP',
    maximumFractionDigits: 2
  })

const toggleFavorite = () => {
  if (props.isFavorited) router.delete(`/listings/${props.listing.id}/favorite`)
  else router.post(`/listings/${props.listing.id}/favorite`)
}

const submitOffer = () => {
  offerForm.post(`/listings/${props.listing.id}/offers`, {
    preserveScroll: true,
    onSuccess: () => offerForm.reset('amount')
  })
}

const startConversation = () => router.post(`/listings/${props.listing.id}/conversations`)
const acceptOffer = (offerId) => router.post(`/offers/${offerId}/accept`)
const rejectOffer = (offerId) => router.post(`/offers/${offerId}/reject`)
</script>

<template>
  <Head :title="listing.title" />

  <div class="space-y-8">

    <!-- 🔙 BACK -->
    <Link href="/listings" class="inline-flex items-center gap-2 text-sky-600 font-semibold hover:underline">
      ← Back to listings
    </Link>

    <!-- 🧱 MAIN GRID -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

      <!-- 🖼 LEFT: LISTING -->
      <section class="xl:col-span-2 bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">

        <!-- IMAGE -->
        <div class="relative">
          <img
            v-if="listing.image"
            :src="`/storage/${listing.image}`"
            class="w-full h-[420px] object-cover"
          />
          <div class="absolute top-4 left-4 bg-black/60 text-white text-xs px-3 py-1 rounded-full">
            {{ listing.category }}
          </div>
        </div>

        <!-- CONTENT -->
        <div class="p-8 space-y-4">
          <h1 class="text-3xl font-extrabold text-slate-900">
            {{ listing.title }}
          </h1>

          <p class="text-slate-600 leading-relaxed whitespace-pre-line">
            {{ listing.description }}
          </p>
        </div>
      </section>

      <!-- 📦 RIGHT: SIDEBAR -->
      <aside class="space-y-6">

        <!-- 💰 PRICE CARD -->
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6">
          <p class="text-sm text-slate-500">Price</p>
          <p class="text-4xl font-extrabold text-emerald-600 mt-1">
            {{ formatPrice(listing.price) }}
          </p>

          <div class="mt-4 text-sm text-slate-600 space-y-1">
            <p>Seller: <span class="font-semibold text-slate-900">{{ listing.user?.name || 'Seller' }}</span></p>
            <p class="text-xs text-slate-400">{{ listing.user?.email }}</p>
          </div>

          <div v-if="isLoggedIn" class="mt-6 space-y-3">
            <Link
  v-if="isOwner"
  :href="`/listings/${listing.id}/edit`"
  class="w-full flex items-center justify-center gap-2 py-3 rounded-xl
         bg-gradient-to-r from-amber-400 to-orange-500
         text-white font-semibold
         shadow-md hover:shadow-lg
         hover:scale-[1.02] active:scale-[0.98]
         transition duration-200"
>
  ✏️ Edit Your Listing
</Link>

            <button
              v-if="!isOwner"
              @click="toggleFavorite"
              class="w-full py-2.5 rounded-xl bg-fuchsia-600 text-white font-semibold hover:bg-fuchsia-700 transition"
            >
              {{ isFavorited ? 'Remove Favorite' : 'Add to Favorites' }}
            </button>

            <Link
              v-if="conversationId"
              :href="`/conversations/${conversationId}`"
              class="w-full py-2.5 rounded-xl bg-sky-600 text-white font-semibold hover:bg-sky-700 transition text-center block"
            >
              Open Chat
            </Link>

            <button
              v-else-if="!isOwner"
              @click="startConversation"
              class="w-full py-2.5 rounded-xl bg-sky-600 text-white font-semibold hover:bg-sky-700 transition"
            >
              Message Seller
            </button>
          </div>
        </div>

        <!-- 💸 OFFER BOX -->
        <div v-if="isLoggedIn && !isOwner" class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6">
          <p class="font-semibold text-slate-900">Make an Offer</p>

          <form @submit.prevent="submitOffer" class="mt-4 space-y-3">
            <input
              v-model="offerForm.amount"
              type="number"
              class="w-full rounded-xl border border-slate-200 px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none"
              placeholder="Enter amount"
            />

            <button class="w-full py-2.5 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
              Submit Offer
            </button>
          </form>

          <div v-if="myOffers.length" class="mt-4 space-y-2">
            <div
              v-for="offer in myOffers"
              :key="offer.id"
              class="flex justify-between text-sm bg-slate-50 rounded-lg px-3 py-2"
            >
              <span>{{ formatPrice(offer.amount) }}</span>
              <span class="capitalize text-slate-500">{{ offer.status }}</span>
            </div>
          </div>
        </div>

        <!-- 📥 RECEIVED OFFERS -->
        <div v-if="isOwner" class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6">
          <p class="font-semibold text-slate-900">Incoming Offers</p>

          <div v-if="receivedOffers.length" class="mt-4 space-y-3">
            <div
              v-for="offer in receivedOffers"
              :key="offer.id"
              class="border rounded-xl p-4 bg-slate-50"
            >
              <div class="flex justify-between">
                <p class="font-bold">{{ formatPrice(offer.amount) }}</p>
                <p class="text-xs text-slate-500 capitalize">{{ offer.status }}</p>
              </div>

              <p class="text-sm text-slate-500 mt-1">
                Buyer: {{ offer.buyer?.name }}
              </p>

              <div v-if="offer.status === 'pending'" class="mt-3 flex gap-2">
                <button @click="acceptOffer(offer.id)" class="flex-1 bg-emerald-600 text-white py-2 rounded-lg hover:bg-emerald-700">
                  Accept
                </button>
                <button @click="rejectOffer(offer.id)" class="flex-1 bg-rose-600 text-white py-2 rounded-lg hover:bg-rose-700">
                  Reject
                </button>
              </div>
            </div>
          </div>

          <p v-else class="text-sm text-slate-400 mt-3">No offers yet.</p>
        </div>

      </aside>
    </div>

    <!-- 🔗 RELATED -->
    <section class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6">
      <h2 class="text-2xl font-bold mb-6">Related Listings</h2>

      <div v-if="relatedListings.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <Link
          v-for="item in relatedListings"
          :key="item.id"
          :href="`/listings/${item.id}`"
          class="group bg-white border rounded-2xl overflow-hidden hover:shadow-lg transition"
        >
          <img
            v-if="item.image"
            :src="`/storage/${item.image}`"
            class="w-full h-36 object-cover group-hover:scale-105 transition"
          />

          <div class="p-3">
            <p class="font-semibold text-slate-900 line-clamp-1">
              {{ item.title }}
            </p>
            <p class="text-sm text-emerald-600 font-semibold">
              {{ formatPrice(item.price) }}
            </p>
          </div>
        </Link>
      </div>
    </section>

  </div>
</template>
