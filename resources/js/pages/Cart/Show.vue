<script setup lang="ts">
import { router } from '@inertiajs/vue3'

const props = defineProps<{
  items: Array<{
    id: number
    product: { id:number; name:string; price_cents:number; stock_quantity:number }
    quantity: number
    line_total_cents: number
  }>
  cart_total_cents: number
}>()

function updateQty(itemId: number, quantity: number) {
    router.patch(`/cart/items/${itemId}`, { quantity })
}
function removeItem(itemId: number) {
  router.delete(`/cart/items/${itemId}`)
}

function checkout() {
  router.post('/checkout')
}
</script>

<template>
  <div class="p-6">
    <h1 class="text-2xl font-semibold">Your Cart</h1>

    <div v-if="props.items.length === 0" class="mt-6 opacity-70">
      Your cart is empty.
    </div>

    <div v-else class="mt-6 space-y-3">
      <div v-for="i in props.items" :key="i.id" class="rounded-lg border p-4 flex items-center justify-between gap-4">
        <div>
          <div class="font-medium">{{ i.product.name }}</div>
          <div class="text-sm opacity-80">
            ${{ (i.product.price_cents / 100).toFixed(2) }} • Stock: {{ i.product.stock_quantity }}
          </div>
          <div class="text-sm mt-1">
            Line total: ${{ (i.line_total_cents / 100).toFixed(2) }}
          </div>
        </div>

        <div class="flex items-center gap-2">
          <input
            class="w-20 rounded border px-2 py-1"
            type="number"
            :min="0"
            :max="i.product.stock_quantity"
            :value="i.quantity"
            @change="updateQty(i.id, Number(($event.target as HTMLInputElement).value))"
          />
          <button class="rounded border px-3 py-2" @click="removeItem(i.id)">Remove</button>
        </div>
      </div>

      <div class="pt-3 text-right font-semibold">
        Total: ${{ (props.cart_total_cents / 100).toFixed(2) }}
      </div>

      <div class="pt-3 flex items-center justify-end gap-3">
        <div class="font-semibold">
            Total: ${{ (props.cart_total_cents / 100).toFixed(2) }}
        </div>

        <button
            class="rounded bg-black px-4 py-2 text-white disabled:opacity-40"
            :disabled="props.items.length === 0"
            @click="checkout"
        >
            Checkout
        </button>
        </div>
    </div>
  </div>
</template>
