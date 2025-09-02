<template>
    <div>
        <h1>{{ course.id }}</h1>
    </div>
</template>

<script setup>
defineProps({
    course: {
        type: Object,
        required: true
    },
    user: {
        type: Object,
        required: true
    },
    questions: {
        type: Array,
        required: true
    },
});
</script>
