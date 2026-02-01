<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

// PROPS AND API CALL
const props = defineProps({
    language: String,
    format: String,
    subject: String,
    exerciseId: String,
    exercise: Array
});
</script>

<template>
    <Head title="Exercises"></Head>
    <div class="mt-16">
        <h1 class="text-4xl my-10">/{{ props.language }}/exercises/{{ props.format }}/{{ props.subject }}/{{ props.exerciseId }}</h1>

        <pre>{{ props.exercise }}</pre>

        <Link href="/" class="underline">Home</Link>
    </div>
</template>
