<script setup>
import { computed, ref } from 'vue'
import ApplicationLogo from '@/Components/ApplicationLogo.vue'
import Dropdown from '@/Components/Dropdown.vue'
import DropdownLink from '@/Components/DropdownLink.vue'
import { Link, usePage } from '@inertiajs/vue3'

const showingNavigationDropdown = ref(false)
const page = usePage()
const user = computed(() => page.props.auth?.user ?? null)

const isActive = (prefix) => page.url.startsWith(prefix)
</script>

<template>
  <div class="market-shell">
    <div class="market-container pt-5">
      <nav class="market-card sticky top-4 z-30 px-4 py-3">
        <div class="flex h-14 items-center justify-between gap-4">

          <!-- LEFT -->
          <div class="flex items-center gap-8">
            <Link :href="route('dashboard')" class="flex items-center gap-2">
              <img src="/images/Gemini_Generated_Image_2dptq42dptq42dpt.png" class="h-10 w-auto object-contain" />
              <span class="hidden sm:inline text-sm font-semibold text-slate-800">SecondHand</span>
            </Link>

            <!-- DESKTOP NAV -->
            <div class="hidden sm:flex items-center gap-2">

              <Link
                :href="route('dashboard')"
                :class="isActive('/dashboard') ? 'bg-sky-600 text-white' : 'text-slate-600 hover:bg-slate-100'"
                class="rounded-lg px-3 py-2 text-sm font-semibold transition"
              >
                Dashboard
              </Link>

              <Link
                :href="route('listings.index')"
                :class="isActive('/listings') ? 'bg-sky-600 text-white' : 'text-slate-600 hover:bg-slate-100'"
                class="rounded-lg px-3 py-2 text-sm font-semibold transition"
              >
                Listings
              </Link>

              <Link
                :href="route('explore')"
                :class="isActive('/explore') ? 'bg-sky-600 text-white' : 'text-slate-600 hover:bg-slate-100'"
                class="rounded-lg px-3 py-2 text-sm font-semibold transition"
              >
                Explore
              </Link>

              <!-- ✅ NEW: MESSAGES -->
              <Link
                href="/conversations"
                :class="isActive('/conversations') ? 'bg-sky-600 text-white' : 'text-slate-600 hover:bg-slate-100'"
                class="rounded-lg px-3 py-2 text-sm font-semibold transition"
              >
                Messages
              </Link>

              <Link
                href="/my-offers"
                :class="isActive('/my-offers') ? 'bg-sky-600 text-white' : 'text-slate-600 hover:bg-slate-100'"
                class="rounded-lg px-3 py-2 text-sm font-semibold transition"
              >
                My Offers
              </Link>

              <Link
                href="/about"
                :class="isActive('/about') ? 'bg-sky-600 text-white' : 'text-slate-600 hover:bg-slate-100'"
                class="rounded-lg px-3 py-2 text-sm font-semibold transition"
              >
                About
              </Link>

            </div>
          </div>

          <!-- RIGHT AUTH -->
          <div v-if="user" class="hidden sm:flex items-center">
            <Dropdown align="right" width="48">
              <template #trigger>
                <button
                  type="button"
                  class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900"
                >
                  {{ user.name }}
                  <svg class="ms-2 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path
                      fill-rule="evenodd"
                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                      clip-rule="evenodd"
                    />
                  </svg>
                </button>
              </template>

              <template #content>
                <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
                <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
              </template>
            </Dropdown>
          </div>

          <!-- GUEST -->
          <div v-else class="hidden sm:flex items-center gap-2">
            <Link href="/login" class="market-btn-soft text-sm px-4 py-2">Log in</Link>
            <Link href="/register" class="market-btn-primary text-sm px-4 py-2">Register</Link>
          </div>

          <!-- MOBILE BUTTON -->
          <button
            @click="showingNavigationDropdown = !showingNavigationDropdown"
            class="sm:hidden inline-flex items-center rounded-lg p-2 text-slate-500 hover:bg-slate-100"
          >
            <svg class="h-6 w-6" viewBox="0 0 24 24">
              <path
                :class="{ hidden: showingNavigationDropdown }"
                d="M4 6h16M4 12h16M4 18h16"
                stroke="currentColor"
                stroke-width="2"
              />
              <path
                :class="{ hidden: !showingNavigationDropdown }"
                d="M6 18L18 6M6 6l12 12"
                stroke="currentColor"
                stroke-width="2"
              />
            </svg>
          </button>

        </div>

        <!-- MOBILE NAV -->
        <div v-if="showingNavigationDropdown" class="sm:hidden border-t border-slate-200 mt-3 pt-3 space-y-2">

          <Link href="/dashboard" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
            Dashboard
          </Link>

          <Link href="/listings" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
            Listings
          </Link>

          <Link href="/explore" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
            Explore
          </Link>

          <!-- ✅ NEW MOBILE -->
          <Link href="/conversations" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
            Messages
          </Link>

          <Link href="/my-offers" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
            My Offers
          </Link>

          <Link href="/about" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
            About
          </Link>

          <div v-if="user" class="border-t border-slate-200 pt-2 mt-2 space-y-2">
            <p class="px-3 text-sm font-semibold text-slate-700">{{ user.name }}</p>
            <p class="px-3 text-xs text-slate-500">{{ user.email }}</p>
            <Link href="/profile" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-100">
              Profile
            </Link>
          </div>

        </div>
      </nav>

      <header v-if="$slots.header" class="mt-5">
        <div class="market-card px-6 py-5">
          <slot name="header" />
        </div>
      </header>

      <main class="mt-5 pb-8">
        <slot />
      </main>

    </div>
  </div>
</template>
