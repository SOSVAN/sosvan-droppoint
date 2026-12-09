<template>
    <div
        :class="['calendar-component', calendarComponentClass]"
        ref="calendarRef"
    >
        <VDatePicker
            v-model="internalDate"
            :allowed-dates="allowedDatesFunc"
            :min-date="isToCalendar ? fromDate : undefined"
            :first-day-of-week="2"
            :attributes="todayAttribute"
            :locale="calendarLocale"
        />
    </div>
</template>

<script lang="ts">
import { ref, onMounted, onBeforeUnmount, computed, watch } from "vue";
import { formatDateToYYYYMMDD } from "../../services/dateService";
import "./calendarComponent.scss";
import { useStore } from "vuex";

export default {
    props: {
        isToCalendar: Boolean,
        date: String,
        fromDate: String,
    },

    setup(props, { emit }) {
        const store = useStore();
        const calendarRef = ref(null);
        const internalDate = ref<string>(props.date);

        watch(internalDate, (newDate) => {
            let date = newDate;
            let formattedDate: string;

            if (!newDate) {
                setDate(null);
                return;
            }

            const newDateObj = new Date(date);
            const fromDateObj = props.fromDate
                ? new Date(props.fromDate)
                : null;

            if (fromDateObj && newDateObj < fromDateObj) {
                formattedDate = formatDateToYYYYMMDD(fromDateObj);
            } else {
                formattedDate = formatDateToYYYYMMDD(newDateObj);
            }

            setDate(formattedDate);
        });

        const setDate = (date: string | null) => {
            emit("date-selected", date);
        };

        const handleOutsideClick = (e: Event) => {
            if (calendarRef.value && !calendarRef.value.contains(e.target)) {
                emit("close-component");
            }
        };

        onMounted(() => {
            document.addEventListener("click", handleOutsideClick);
        });

        onBeforeUnmount(() => {
            document.removeEventListener("click", handleOutsideClick);
        });

        const calendarComponentClass = computed(() => {
            return props.isToCalendar ? "is-to-calendar" : "";
        });

        const allowedDatesFunc = computed(() => {
            if (props.isToCalendar && props.fromDate) {
                const fromDateObj = new Date(props.fromDate);
                return (date: string) => {
                    const currentDate = new Date(date);
                    return currentDate >= fromDateObj;
                };
            }
            return () => true;
        });

        const todayAttribute = computed(() => {
            const today = formatDateToYYYYMMDD(new Date());
            return [
                {
                    dates: today,
                    dot: true, //
                    class: "highlight-today",
                },
            ];
        });

        const calendarLocale = computed(() => {
            switch (store.state.locale) {
                case "en":
                    return "en-US";
                case "lt":
                    return "lt-LT";
                case "ru":
                    return "ru-RU";
                default:
                    return "en-US";
            }
        });

        return {
            calendarRef,
            calendarComponentClass,
            internalDate,
            allowedDatesFunc,
            fromDate: props.fromDate,
            todayAttribute,
            calendarLocale,
        };
    },
};
</script>
