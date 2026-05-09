const { createApp } = Vue;

createApp({
    data() {
        return {
            products: [],
            isLoading: false,
            loadError: '',
            isSubmitting: false,
            orderSuccess: '',
            orderError: '',
            form: {
                productId: 0,
                quantity: 1,
            },
            errors: {
                productId: '',
                quantity: '',
            },
        };
    },

    computed: {
        selectedProduct() {
            return this.products.find((product) => product.id === Number(this.form.productId)) || null;
        },
    },

    mounted() {
        this.loadProducts();
    },

    methods: {
        async loadProducts() {
            this.isLoading = true;
            this.loadError = '';
            this.orderSuccess = '';
            this.orderError = '';

            try {
                const response = await fetch('../ajax/products.php', {
                    headers: {
                        Accept: 'application/json',
                    },
                });
                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Не удалось загрузить товары');
                }

                this.products = result.data;
            } catch (error) {
                this.loadError = error.message || 'Ошибка загрузки товаров';
            } finally {
                this.isLoading = false;
            }
        },

        validateForm() {
            this.errors.productId = '';
            this.errors.quantity = '';
            this.orderSuccess = '';
            this.orderError = '';

            if (!this.form.productId) {
                this.errors.productId = 'Выберите товар';
            }

            if (!this.form.quantity || this.form.quantity <= 0) {
                this.errors.quantity = 'Количество должно быть больше нуля';
            }

            if (this.selectedProduct && this.form.quantity > this.selectedProduct.quantity) {
                this.errors.quantity = `Нельзя заказать больше доступного остатка: ${this.selectedProduct.quantity}`;
            }

            return !this.errors.productId && !this.errors.quantity;
        },

        async submitOrder() {
            if (!this.validateForm()) {
                return;
            }

            this.isSubmitting = true;

            try {
                const response = await fetch('../ajax/order.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                    },
                    body: JSON.stringify({
                        productId: this.form.productId,
                        quantity: this.form.quantity,
                    }),
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Не удалось оформить заказ');
                }

                const product = this.selectedProduct;

                if (product) {
                    product.quantity -= this.form.quantity;
                }

                this.orderSuccess = 'Заказ успешно оформлен. Остаток обновлён в таблице.';
                this.form.quantity = 1;
            } catch (error) {
                this.orderError = error.message || 'Ошибка оформления заказа';
            } finally {
                this.isSubmitting = false;
            }
        },

        formatPrice(price) {
            return new Intl.NumberFormat('ru-RU', {
                style: 'currency',
                currency: 'RUB',
                maximumFractionDigits: 0,
            }).format(price);
        },
    },
}).mount('#app');
