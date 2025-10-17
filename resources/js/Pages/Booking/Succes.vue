<template>
    <div class="success-modal">
        <h2>Бронирование успешно создано!</h2>
        <p>Услуга: {{ booking.service.name }}</p>
        <p>Дата и время: {{ formatDateTime(booking.start_time) }}</p>
        <p>Имя: {{ booking.customer_name }}</p>
        <p>Телефон: {{ booking.customer_phone }}</p>

        <button @click="goHome">Вернуться на главную</button>
    </div>
</template>

<script>
import { Inertia } from '@inertiajs/inertia'

export default {
    props: ['booking'],
    setup() {
        const formatDateTime = (dateString) => {
            return new Date(dateString).toLocaleString('ru-RU')
        }

        const goHome = () => {
            Inertia.visit('/')
        }

        return {
            formatDateTime,
            goHome
        }
    }
}
</script>
