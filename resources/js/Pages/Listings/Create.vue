<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'

defineOptions({
  layout: AuthenticatedLayout
})

const form = useForm({
  title: '',
  description: '',
  category: 'motors',
  price: '',
  image: null
})

const submit = () => {
  form.post('/listings', {
    forceFormData: true
  })
}
</script>

<template>
  <Head title="Create Listing">
    <meta name="description" content="Create a new listing in the second-hand marketplace." />
  </Head>

  <div class="flex justify-center p-4 md:p-8">
    <form
      @submit.prevent="submit"
      class="market-card p-8 w-full max-w-2xl space-y-5"
    >
      <h1 class="text-3xl font-bold mb-1">Create Listing</h1>
      <p class="text-slate-500 mb-4">Write a clear title, honest description, and fair price.</p>

      <input
        v-model="form.title"
        placeholder="Title"
        class="market-input"
      />

      <textarea
        v-model="form.description"
        placeholder="Description"
        class="market-input min-h-32"
      ></textarea>

      <select v-model="form.category" class="market-input">
        <option value="motors">Motors</option>
        <option value="cars">Cars</option>
      </select>

      <input
        v-model="form.price"
        type="number"
        placeholder="Price"
        class="market-input"
      />

      <input
        type="file"
        @change="e => form.image = e.target.files[0]"
        class="market-input p-2"
      />

      <button class="market-btn-primary w-full py-3">
        Post Listing
      </button>
    </form>
  </div>
</template>
