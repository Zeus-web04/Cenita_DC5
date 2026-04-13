<script setup>
</script>

<template>
  <div>
    <!-- Navbar -->
    <nav style="padding:10px; background:#111; color:white;">
      <a href="/listings" style="margin-right:10px;">Listings</a>
      <a href="/dashboard">Dashboard</a>
    </nav>

    <!-- Content -->
    <main style="padding:20px;">
      <slot />
    </main>
  </div>
</template>
