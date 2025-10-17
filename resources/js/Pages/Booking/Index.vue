<template>
    <div>
        <h1>Бронирование услуг</h1>

        <div v-if="!selectedService">
            <h2>Выберите услугу:</h2>
            <div class="service-list row">
                <div
                    v-for="service in services"
                    :key="service.id"
                    class="service-card col-2 card m-2"
                >
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ service.name }}</h5>
                        <p class="card-text mt-auto">Забронировать на:</p>
                        {{ service.serviceDuration }}
                        <div

                            class="d-flex flex-column gap-2"
                        >
                            <button
                                v-for="duration in service.service_duration"
                                :key="duration.id"
                                class="btn btn-primary"
                                @click="selectService(service, duration.duration)"
                            >
                                {{ duration.duration }} минут
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else>
            <h2>Выбрана: {{ selectedService.name }} ({{ selectedDuration }} минут)</h2>
            <button class="btn btn-light" @click="selectedService = null">← Назад</button>

            <div class="calendar">
                <h3>Текущая неделя</h3>
                <div class="week-days row">
                    <div
                        v-for="day in weekDays"
                        :key="day.date"
                        :class="['day', { 'sunday': day.isSunday, 'selected': selectedDay === day.date }]"
                        @click="selectDay(day)"
                        class="col-2 d-flex flex-column gap-2 mt-2"
                    >
                        <div>{{ day.dayName }}. {{ day.date }}</div>
                        <button
                            class="btn btn-primary"
                            @click="selectDay(day)"
                        >
                            Выбрать время
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="selectedDay && !loadingSlots">
                <h3 class="mt-3">Доступные слоты на {{ selectedDay }}</h3>
                <div class="time-slots d-flex gap-2">
                    <button
                        v-for="slot in availableSlots"
                        :key="slot"
                        class="time-slot btn btn-success"
                        @click="selectTime(slot)"
                    >
                        {{ slot }}
                    </button>
                </div>

                <div v-if="availableSlots.length === 0">
                    Нет доступных слотов на этот день
                </div>
            </div>

            <div v-if="selectedTime" class="mt-2">
                <h3>Заполните данные:</h3>
                <form @submit.prevent="submitBooking" class="row">
                    <div class="col-3">
                        <input v-model="form.customer_name" placeholder="Ваше имя" class="form-control" required>
                    </div>
                    <div class="col-3">
                        <input v-model="form.customer_phone" placeholder="Ваш телефон" class="form-control" required>
                    </div>
                    <div class="col-3">
                        <button class="btn btn-success" type="submit">Забронировать</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { useForm } from '@inertiajs/inertia-vue3';
import { Inertia } from '@inertiajs/inertia'

export default {
    props: ['services'],
    setup() {
        const selectedService = ref(null);
        const selectedDuration = ref(null);
        const selectedDay = ref(null);
        const selectedTime = ref(null);
        const availableSlots = ref([]);
        const loadingSlots = ref(false);

        const form = useForm({
            service_id: null,
            customer_name: '',
            customer_phone: '',
            start_time: null
        });

        const weekDays = computed(() => {
            const days = [];
            const today = new Date();

            for (let i = 0; i < 7; i++) {
                const date = new Date(today);
                date.setDate(today.getDate() + i);

                days.push({
                    date: date.toISOString().split('T')[0],
                    dayName: ['Вс', 'Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб'][date.getDay()],
                    isSunday: date.getDay() === 0
                });
            }

            return days;
        });

        const selectService = (service, duration) => {
            selectedService.value = service;
            selectedDuration.value = duration;
            form.service_id = service.id;
        };

        const selectDay = async (day) => {
            if (day.isSunday) return;

            selectedDay.value = day.date;
            selectedTime.value = null;
            loadingSlots.value = true;

            try {
                const response = await axios.get('/api/available-slots', {
                    params: {
                        service_id: selectedService.value.id,
                        duration: selectedDuration.value,
                        date: day.date
                    }
                });

                availableSlots.value = response.data.data.slots;
            } catch (error) {
                console.error('Error fetching slots:', error);
            } finally {
                loadingSlots.value = false;
            }
        };

        const selectTime = (time) => {
            selectedTime.value = time;
            const dateTime = `${selectedDay.value}T${time}:00`;
            form.start_time = dateTime;
        };

        const submitBooking = () => {
            Inertia.post('/booking', form);
        };

        return {
            selectedService,
            selectedDuration,
            selectedDay,
            selectedTime,
            availableSlots,
            loadingSlots,
            weekDays,
            form,
            selectService,
            selectDay,
            selectTime,
            submitBooking
        };
    }
};
</script>
