<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  conversations: Array
})

const formatMessage = (msg) => {
  if (!msg) return 'No messages yet...'
  return msg.length > 60 ? msg.substring(0, 60) + '...' : msg
}
</script>

<template>
  <div class="min-h-screen px-4 py-8">

    <!-- HEADER -->
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-slate-800">Messages</h1>
      <p class="text-sm text-slate-500">Chat with buyers and sellers</p>
    </div>

    <!-- EMPTY STATE -->
    <div v-if="!conversations || conversations.length === 0"
         class="flex flex-col items-center justify-center py-20 text-center">
      <div class="text-5xl mb-4">💬</div>
      <h2 class="text-xl font-semibold text-slate-700">No conversations yet</h2>
      <p class="text-sm text-slate-500">Start chatting with sellers or buyers from listings</p>
    </div>

    <!-- CONVERSATIONS LIST -->
    <div v-else class="grid gap-4">

      <Link
        v-for="conv in conversations"
        :key="conv.id"
        :href="`/conversations/${conv.id}`"
        class="group flex items-center gap-4 p-4 rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200"
      >

        <!-- LISTING IMAGE -->
        <div class="w-14 h-14 rounded-xl overflow-hidden bg-slate-100 flex-shrink-0">
          <img
            v-if="conv.listing?.image"
            :src="`/storage/${conv.listing.image}`"
            class="w-full h-full object-cover"
          />
          <div v-else class="w-full h-full flex items-center justify-center text-slate-400 text-xs">
            No Img
          </div>
        </div>

        <!-- INFO -->
        <div class="flex-1 min-w-0">

          <!-- NAME -->
          <div class="flex items-center justify-between">
            <h2 class="font-semibold text-slate-800 truncate">
              {{ conv.other_user.name }}
            </h2>

            <span class="text-xs text-slate-400">
              ${{ conv.listing?.price }}
            </span>
          </div>

          <!-- LISTING TITLE -->
          <p class="text-xs text-slate-500 truncate">
            {{ conv.listing?.title }}
          </p>

          <!-- LAST MESSAGE -->
          <p class="text-sm text-slate-600 mt-1 truncate">
            {{ formatMessage(conv.last_message) }}
          </p>
        </div>

        <!-- ARROW -->
        <div class="text-slate-400 group-hover:translate-x-1 transition">
          →
        </div>

      </Link>

    </div>
  </div>
</template>
