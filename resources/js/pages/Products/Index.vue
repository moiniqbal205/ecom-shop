<script setup lang="ts">
import { router } from '@inertiajs/vue3'

const props = defineProps<{
  products: { data: Array<{ id:number; name:string; price_cents:number; stock_quantity:number }> }
}>()

function addToCart(productId: number) {
    router.post('/cart/items', { product_id: productId, quantity: 1 })

}

function goToCart() {
  router.visit('/cart')
}

</script>

<template>
  <div class="p-6">
    <h1 class="text-2xl font-semibold">Products</h1>

    <div class="mt-6 grid gap-4 md:grid-cols-3">
      <div v-for="p in props.products.data" :key="p.id" class="rounded-lg border p-4">
        <div class="font-medium">{{ p.name }}</div>
        <div class="text-sm opacity-80">${{ (p.price_cents / 100).toFixed(2) }}</div>
        <div class="text-sm mt-1">Stock: {{ p.stock_quantity }}</div>

        <button
          class="mt-3 rounded bg-black px-3 py-2 text-white disabled:opacity-40"
          :disabled="p.stock_quantity === 0"
          @click="addToCart(p.id)"
        >
          Add to cart
        </button>

      </div>
    </div>

    <div class="flex justify-end mt-6">
        <button class="rounded border px-4 py-2" @click="goToCart">Go to cart</button>
    </div>
  </div>
</template>
