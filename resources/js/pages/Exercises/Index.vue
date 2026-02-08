<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useExercises, type Exercise } from '@/composables/useExercises';
import ExerciseBox from '@/components/BentoBox/ExerciseBox.vue';

const props = defineProps<{
    language: string;
    format: string;
    subject: string;
    exercises?: Exercise[];
    apiEndpoint?: string;
}>();

const { data: exercises, isLoading, error } = useExercises({
    exercises: props.exercises,
    apiEndpoint: props.apiEndpoint,
});
</script>

<template>
    <Head title="Exercises"></Head>
    <div class="min-h-screen bg-[#FAF7F2] text-zinc-900 selection:bg-amber-700 selection:text-white">
        <div class="fixed inset-0 pointer-events-none opacity-[0.4] z-0"
             style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%270 0 256 256%27 xmlns=%27http://www.w3.org/2000/svg%27%3E%3Cfilter id=%27noise%27%3E%3CfeTurbulence type=%27fractalNoise%27 baseFrequency=%270.8%27 numOctaves=%274%27 stitchTiles=%27stitch%27/%3E%3C/filter%3E%3Crect width=%27100%25%27 height=%27100%25%27 filter=%27url(%23noise)%27 opacity=%270.04%27/%3E%3C/svg%3E');">
        </div>

        <header class="border-b-4 border-zinc-900 px-6 py-10 relative overflow-hidden bg-white/50">
            <div class="absolute top-0 right-0 w-96 h-96 bg-amber-100 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 opacity-60"></div>
            <div class="max-w-4xl mx-auto relative">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-block w-2 h-2 bg-[#C45D3A] rounded-full"></span>
                    <span class="text-xs uppercase tracking-[0.3em] text-zinc-500 font-medium">Learning Module</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black uppercase tracking-tight leading-[0.9]">
                    <span class="text-[#C45D3A]">Perfect</span>
                    <span class="block text-zinc-900">Attack</span>
                </h1>
                <p class="mt-6 text-zinc-600 max-w-md text-sm leading-relaxed border-l-2 border-zinc-300 pl-4">
                    Master the Dutch present tense through intensive gap-fill exercises.
                    Complete all challenges to unlock the next level.
                </p>

                <div class="mt-10 flex items-center gap-4">
                    <div class="flex gap-2">
                        <div class="w-6 h-2 bg-zinc-200 rounded-full"></div>
                        <div class="w-6 h-2 bg-zinc-200 rounded-full"></div>
                        <div class="w-6 h-2 bg-zinc-200 rounded-full"></div>
                        <div class="w-6 h-2 bg-zinc-200 rounded-full"></div>
                        <div class="w-6 h-2 bg-zinc-200 rounded-full"></div>
                        <div class="w-6 h-2 bg-zinc-200 rounded-full"></div>
                        <div class="w-6 h-2 bg-zinc-200 rounded-full"></div>
                    </div>
                    <span class="text-xs text-zinc-400 font-bold uppercase tracking-wider">0 of 7</span>
                </div>
            </div>
        </header>

        <main class="px-6 py-12 relative z-10">
            <div class="max-w-4xl mx-auto space-y-8">
                <div v-if="isLoading" class="animate-pulse space-y-2">
                    <div class="h-6 bg-gray-200 rounded w-3/4"></div>
                    <div class="h-6 bg-gray-200 rounded w-1/2"></div>
                    <div class="h-6 bg-gray-200 rounded w-2/3"></div>
                </div>

                <div v-else-if="error" class="text-red-500">
                    {{ error }}
                </div>

                <template v-else>
                    <exercise-box v-for="(exercise, index) in exercises"
                        :key="exercise.id"
                        :language="props.language"
                        :format="props.format"
                        :subject="props.subject"
                        :exercise="exercise"
                        :index="index + 1"></exercise-box>
                </template>
            </div>
        </main>
    </div>
</template>
