<template>
    <div>
        <nav style="background: white; padding: 1rem; margin-bottom: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="max-width: 1200px; margin: 0 auto; display: flex; gap: 1rem;">
                <Link href="/" style="font-weight: bold;">Dashboard</Link>
                <Link href="/suppliers">Suppliers</Link>
                <Link href="/products">Products</Link>
                <Link href="/inventories">Inventory</Link>
            </div>
        </nav>
        
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
            <slot />
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>