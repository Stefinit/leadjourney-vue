<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Trash2, ShoppingBag, ArrowLeft } from 'lucide-vue-next';
import { ref } from 'vue';

interface Product {
    id: number;
    name: string;
    price: string;
    stock_quantity: number;
}

interface CartItem {
    id: number;
    quantity: number;
    product: Product;
}

const props = defineProps<{
    cartItems: CartItem[];
    total: string;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Cart',
        href: '/cart',
    },
];

const quantities = ref<Record<number, number>>(
    props.cartItems.reduce((acc, item) => {
        acc[item.id] = item.quantity;
        return acc;
    }, {} as Record<number, number>)
);

const updateQuantity = (cartItemId: number) => {
    const form = useForm({
        quantity: quantities.value[cartItemId],
    });

    form.put(`/cart/${cartItemId}`, {
        preserveScroll: true,
    });
};

const removeItem = (cartItemId: number) => {
    router.delete(`/cart/${cartItemId}`, {
        preserveScroll: true,
    });
};

const checkout = () => {
    router.post('/orders', {}, {
        preserveScroll: false,
    });
};

const goToProducts = () => {
    router.visit('/products');
};
</script>

<template>
    <Head title="Shopping Cart" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold">Shopping Cart</h1>
                <Button @click="goToProducts" variant="outline">
                    <ArrowLeft class="mr-2 h-4 w-4" />
                    Continue Shopping
                </Button>
            </div>

            <div v-if="cartItems.length === 0" class="flex flex-col items-center justify-center py-12">
                <ShoppingBag class="h-16 w-16 text-muted-foreground mb-4" />
                <p class="text-xl text-muted-foreground mb-4">Your cart is empty</p>
                <Button @click="goToProducts">
                    Browse Products
                </Button>
            </div>

            <div v-else class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 space-y-4">
                    <Card v-for="item in cartItems" :key="item.id">
                        <CardHeader>
                            <div class="flex items-start justify-between">
                                <CardTitle>{{ item.product.name }}</CardTitle>
                                <Button
                                    @click="removeItem(item.id)"
                                    variant="ghost"
                                    size="icon"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </Button>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-2xl font-bold">${{ item.product.price }}</p>
                                    <p class="text-sm text-muted-foreground">
                                        {{ item.product.stock_quantity }} in stock
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <Input
                                        v-model.number="quantities[item.id]"
                                        type="number"
                                        min="1"
                                        :max="item.product.stock_quantity"
                                        class="w-20"
                                        @change="updateQuantity(item.id)"
                                    />
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <div class="lg:col-span-1">
                    <Card class="sticky top-4">
                        <CardHeader>
                            <CardTitle>Order Summary</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span>Subtotal</span>
                                    <span>${{ total }}</span>
                                </div>
                                <div class="border-t pt-2 flex justify-between font-bold text-lg">
                                    <span>Total</span>
                                    <span>${{ total }}</span>
                                </div>
                            </div>
                        </CardContent>
                        <CardFooter>
                            <Button @click="checkout" class="w-full" size="lg">
                              gh auth status
                              Checkout
                            </Button>
                        </CardFooter>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
