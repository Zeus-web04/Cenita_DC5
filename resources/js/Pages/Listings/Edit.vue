<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'

defineOptions({
  layout: AuthenticatedLayout
})

const props = defineProps({
  listing: Object
})

const form = useForm({
  title: props.listing.title,
  description: props.listing.description,
  category: props.listing.category || 'motors',
  price: props.listing.price,
})

const submit = () => {
  form.put(`/listings/${props.listing.id}`)
}
</script>

<template>
  <Head title="Edit Listing">
    <meta name="description" content="Update an existing marketplace listing." />
  </Head>

  <div class="flex justify-center p-4 md:p-8">
    <form @submit.prevent="submit"
          class="market-card p-8 w-full max-w-2xl space-y-5">
      <h1 class="text-3xl font-bold mb-1">Edit Listing</h1>
      <p class="text-slate-500 mb-4">Keep your listing details updated to attract more buyers.</p>

      <input v-model="form.title"
             class="market-input" />

      <textarea v-model="form.description"
                class="market-input min-h-32"></textarea>

      <select v-model="form.category" class="market-input">
        <option value="motors">Motors</option>
        <option value="cars">Cars</option>
      </select>

      <input v-model="form.price"
             type="number"
             class="market-input" />

      <button class="market-btn w-full bg-amber-500 text-white hover:bg-amber-600 py-3">
        Update Listing
      </button>
    </form>
  </div>
</template>
