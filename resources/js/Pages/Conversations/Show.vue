<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

defineOptions({
  layout: AuthenticatedLayout
})

const props = defineProps({
  conversation: {
    type: Object,
    required: true
  }
})

const page = usePage()
const currentUserId = computed(() => page.props.auth?.user?.id ?? null)

const form = useForm({
  body: ''
})

const sendMessage = () => {
  form.post(`/conversations/${props.conversation.id}/messages`, {
    preserveScroll: true,
    onSuccess: () => form.reset('body')
  })
}
</script>

<template>
  <Head title="Conversation" />

  <div>
    <div class="max-w-4xl mx-auto px-1 py-2">
      <Link :href="`/listings/${conversation.listing_id}`" class="text-sky-700 font-semibold hover:underline">
        Back to listing
      </Link>

      <div class="mt-4 market-card p-6">
        <h1 class="text-2xl font-bold text-slate-900">{{ conversation.listing?.title }}</h1>
        <p class="text-sm text-slate-500 mt-1">
          Chat between {{ conversation.buyer?.name }} and {{ conversation.seller?.name }}
        </p>
      </div>

      <div class="mt-4 market-card p-4 space-y-3 max-h-[460px] overflow-y-auto">
        <div
          v-for="message in conversation.messages"
          :key="message.id"
          class="flex"
          :class="message.sender_id === currentUserId ? 'justify-end' : 'justify-start'"
        >
          <div
            class="max-w-[75%] rounded-xl px-4 py-2"
              :class="message.sender_id === currentUserId ? 'bg-sky-600 text-white' : 'bg-slate-100 text-slate-800 border border-slate-200'"
          >
            <p class="text-xs opacity-80 mb-1">{{ message.sender?.name }}</p>
            <p>{{ message.body }}</p>
          </div>
        </div>
      </div>

      <form @submit.prevent="sendMessage" class="mt-4 market-card p-4 flex gap-3">
        <input
          v-model="form.body"
          type="text"
          class="market-input flex-1"
          placeholder="Type your message..."
        />
        <button class="market-btn-primary px-5">
          Send
        </button>
      </form>
    </div>
  </div>
</template>
