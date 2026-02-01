<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { show } from '@/actions/App/Http/Controllers/ExerciseController';
import { useExercises, type Exercise } from '@/composables/useExercises';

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
    <div class="mt-16">
        <h1 class="text-4xl my-10">/{{ props.language }}/exercises/{{ props.format }}/{{ props.subject }}</h1>

        <div v-if="isLoading" class="animate-pulse space-y-2">
            <div class="h-6 bg-gray-200 rounded w-3/4"></div>
            <div class="h-6 bg-gray-200 rounded w-1/2"></div>
            <div class="h-6 bg-gray-200 rounded w-2/3"></div>
        </div>

        <div v-else-if="error" class="text-red-500">
            {{ error }}
        </div>

        <ul v-else>
            <li v-for="exercise in exercises" :key="exercise.id">
                <Link :href="show({ language: props.language, format: props.format, subject: props.subject, exerciseId: exercise.id })">
                    {{ exercise.title }}
                </Link>
            </li>
        </ul>

            <div class="min-h-screen bg-[#0a0a0a] text-white font-mono selection:bg-lime-400 selection:text-black">
                <!-- Noise overlay -->
                <div class="fixed inset-0 pointer-events-none opacity-[0.03] z-50"
                     style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%270 0 256 256%27 xmlns=%27http://www.w3.org/2000/svg%27%3E%3Cfilter id=%27noise%27%3E%3CfeTurbulence type=%27fractalNoise%27 baseFrequency=%270.9%27 numOctaves=%274%27 stitchTiles=%27stitch%27/%3E%3C/filter%3E%3Crect width=%27100%25%27 height=%27100%25%27 filter=%27url(%23noise)%27/%3E%3C/svg%3E');">
                </div>

                <!-- Header -->
                <header class="border-b-4 border-lime-400 px-6 py-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-lime-400/10 blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                    <div class="max-w-4xl mx-auto relative">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="inline-block w-3 h-3 bg-lime-400 animate-pulse"></span>
                            <span class="text-xs uppercase tracking-[0.3em] text-zinc-500">Learning Module</span>
                        </div>
                        <h1 class="text-5xl md:text-7xl font-black uppercase tracking-tight">
                            <span class="text-lime-400">Perfect</span>
                            <span class="block text-white/90">Attack</span>
                        </h1>
                        <p class="mt-4 text-zinc-400 max-w-md text-sm leading-relaxed border-l-2 border-zinc-700 pl-4">
                            Master the Dutch present tense through intensive gap-fill exercises.
                            Complete all challenges to unlock the next level.
                        </p>

                        <!-- Progress indicator -->
                        <div class="mt-8 flex items-center gap-4">
                            <div class="flex-1 h-2 bg-zinc-800 relative overflow-hidden">
                                <div class="absolute inset-y-0 left-0 w-0 bg-lime-400 transition-all duration-500" style="width: 0%"></div>
                                <div class="absolute inset-0 bg-[repeating-linear-gradient(90deg,transparent,transparent_4px,rgba(0,0,0,0.3)_4px,rgba(0,0,0,0.3)_8px)]"></div>
                            </div>
                            <span class="text-xs text-zinc-500 font-bold">0/3</span>
                        </div>
                    </div>
                </header>

                <!-- Main content -->
                <main class="px-6 py-12">
                    <div class="max-w-4xl mx-auto space-y-6">

                        <!-- Exercise 1 -->
                        <article class="group relative border-2 border-zinc-800 bg-zinc-900/50 hover:border-lime-400/50 transition-all duration-300">
                            <!-- Exercise number badge -->
                            <div class="absolute -top-4 -left-2 bg-lime-400 text-black px-4 py-1 font-black text-2xl skew-x-[-6deg]">
                                01
                            </div>

                            <!-- Status indicator -->
                            <div class="absolute top-4 right-4 flex items-center gap-2">
                                <span class="text-[10px] uppercase tracking-widest text-zinc-500">Ready</span>
                                <span class="w-2 h-2 bg-zinc-600 rounded-full"></span>
                            </div>

                            <div class="p-8 pt-10">
                                <!-- Meta info -->
                                <div class="flex flex-wrap gap-3 mb-6">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-800 text-xs uppercase tracking-wider text-zinc-400 border border-zinc-700">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                Fill in the blank
              </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-800 text-xs uppercase tracking-wider text-zinc-400 border border-zinc-700">
                🇳🇱 Dutch
              </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-lime-400/20 text-xs uppercase tracking-wider text-lime-400 border border-lime-400/30 font-bold">
                A1
              </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-800 text-xs uppercase tracking-wider text-zinc-400 border border-zinc-700">
                Present Tense
              </span>
                                </div>

                                <!-- Title -->
                                <h2 class="text-2xl font-bold text-white mb-3 group-hover:text-lime-400 transition-colors capitalize">
                                    Et Nesciunt Consectetur Et Et
                                </h2>

                                <!-- Description -->
                                <p class="text-zinc-400 text-sm mb-6">
                                    At nesciunt dolorem ut laborum.
                                </p>

                                <!-- Action area -->
                                <div class="flex items-center justify-between pt-6 border-t border-zinc-800">
              <span class="text-[10px] text-zinc-600 uppercase tracking-widest">
                Available since Jan 25, 2026
              </span>
                                    <button class="group/btn relative px-6 py-3 bg-lime-400 text-black font-bold uppercase tracking-wider text-sm overflow-hidden hover:bg-lime-300 transition-colors">
                <span class="relative z-10 flex items-center gap-2">
                  Start
                  <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                  </svg>
                </span>
                                    </button>
                                </div>
                            </div>

                            <!-- Decorative corner -->
                            <div class="absolute bottom-0 right-0 w-16 h-16 border-t-2 border-l-2 border-zinc-700 -translate-x-4 translate-y-4 opacity-0 group-hover:opacity-100 group-hover:translate-x-0 group-hover:translate-y-0 transition-all duration-300"></div>
                        </article>

                        <!-- Exercise 2 -->
                        <article class="group relative border-2 border-zinc-800 bg-zinc-900/50 hover:border-lime-400/50 transition-all duration-300">
                            <!-- Exercise number badge -->
                            <div class="absolute -top-4 -left-2 bg-lime-400 text-black px-4 py-1 font-black text-2xl skew-x-[-6deg]">
                                02
                            </div>

                            <!-- Status indicator -->
                            <div class="absolute top-4 right-4 flex items-center gap-2">
                                <span class="text-[10px] uppercase tracking-widest text-zinc-500">Locked</span>
                                <svg class="w-4 h-4 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>

                            <div class="p-8 pt-10">
                                <!-- Meta info -->
                                <div class="flex flex-wrap gap-3 mb-6">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-800 text-xs uppercase tracking-wider text-zinc-400 border border-zinc-700">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                Fill in the blank
              </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-800 text-xs uppercase tracking-wider text-zinc-400 border border-zinc-700">
                🇳🇱 Dutch
              </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-lime-400/20 text-xs uppercase tracking-wider text-lime-400 border border-lime-400/30 font-bold">
                A1
              </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-800 text-xs uppercase tracking-wider text-zinc-400 border border-zinc-700">
                Present Tense
              </span>
                                </div>

                                <!-- Title -->
                                <h2 class="text-2xl font-bold text-white mb-3 group-hover:text-lime-400 transition-colors capitalize">
                                    Et Omnis Sunt Voluptatem Animi
                                </h2>

                                <!-- Description -->
                                <p class="text-zinc-400 text-sm mb-6">
                                    Odit iusto officia amet quod.
                                </p>

                                <!-- Action area -->
                                <div class="flex items-center justify-between pt-6 border-t border-zinc-800">
              <span class="text-[10px] text-zinc-600 uppercase tracking-widest">
                Available since Jan 25, 2026
              </span>
                                    <button class="group/btn relative px-6 py-3 bg-zinc-800 text-zinc-500 font-bold uppercase tracking-wider text-sm cursor-not-allowed">
                <span class="relative z-10 flex items-center gap-2">
                  Locked
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                </span>
                                    </button>
                                </div>
                            </div>

                            <!-- Decorative corner -->
                            <div class="absolute bottom-0 right-0 w-16 h-16 border-t-2 border-l-2 border-zinc-700 -translate-x-4 translate-y-4 opacity-0 group-hover:opacity-100 group-hover:translate-x-0 group-hover:translate-y-0 transition-all duration-300"></div>
                        </article>

                        <!-- Exercise 3 -->
                        <article class="group relative border-2 border-zinc-800 bg-zinc-900/50 hover:border-lime-400/50 transition-all duration-300">
                            <!-- Exercise number badge -->
                            <div class="absolute -top-4 -left-2 bg-lime-400 text-black px-4 py-1 font-black text-2xl skew-x-[-6deg]">
                                03
                            </div>

                            <!-- Status indicator -->
                            <div class="absolute top-4 right-4 flex items-center gap-2">
                                <span class="text-[10px] uppercase tracking-widest text-zinc-500">Locked</span>
                                <svg class="w-4 h-4 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>

                            <div class="p-8 pt-10">
                                <!-- Meta info -->
                                <div class="flex flex-wrap gap-3 mb-6">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-800 text-xs uppercase tracking-wider text-zinc-400 border border-zinc-700">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                Fill in the blank
              </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-800 text-xs uppercase tracking-wider text-zinc-400 border border-zinc-700">
                🇳🇱 Dutch
              </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-lime-400/20 text-xs uppercase tracking-wider text-lime-400 border border-lime-400/30 font-bold">
                A1
              </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-800 text-xs uppercase tracking-wider text-zinc-400 border border-zinc-700">
                Present Tense
              </span>
                                </div>

                                <!-- Title -->
                                <h2 class="text-2xl font-bold text-white mb-3 group-hover:text-lime-400 transition-colors capitalize">
                                    Doloremque Illo Eligendi Ut Animi
                                </h2>

                                <!-- Description -->
                                <p class="text-zinc-400 text-sm mb-6">
                                    Exercitationem necessitatibus animi accusamus autem quas.
                                </p>

                                <!-- Action area -->
                                <div class="flex items-center justify-between pt-6 border-t border-zinc-800">
              <span class="text-[10px] text-zinc-600 uppercase tracking-widest">
                Available since Jan 25, 2026
              </span>
                                    <button class="group/btn relative px-6 py-3 bg-zinc-800 text-zinc-500 font-bold uppercase tracking-wider text-sm cursor-not-allowed">
                <span class="relative z-10 flex items-center gap-2">
                  Locked
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                </span>
                                    </button>
                                </div>
                            </div>

                            <!-- Decorative corner -->
                            <div class="absolute bottom-0 right-0 w-16 h-16 border-t-2 border-l-2 border-zinc-700 -translate-x-4 translate-y-4 opacity-0 group-hover:opacity-100 group-hover:translate-x-0 group-hover:translate-y-0 transition-all duration-300"></div>
                        </article>

                    </div>
                </main>

                <!-- Footer -->
                <footer class="border-t-2 border-zinc-800 px-6 py-8 mt-12">
                    <div class="max-w-4xl mx-auto flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-lime-400 flex items-center justify-center font-black text-black text-lg skew-x-[-6deg]">
                                PA
                            </div>
                            <span class="text-xs text-zinc-600 uppercase tracking-widest">Perfect Attack © 2026</span>
                        </div>
                        <div class="flex items-center gap-6">
                            <span class="text-xs text-zinc-500 uppercase tracking-wider hover:text-lime-400 cursor-pointer transition-colors">Help</span>
                            <span class="text-xs text-zinc-500 uppercase tracking-wider hover:text-lime-400 cursor-pointer transition-colors">Settings</span>
                        </div>
                    </div>
                </footer>

                <!-- Decorative grid lines -->
                <div class="fixed inset-0 pointer-events-none z-0 opacity-[0.02]"
                     style="background-image: linear-gradient(to right, white 1px, transparent 1px), linear-gradient(to bottom, white 1px, transparent 1px); background-size: 100px 100px;">
                </div>
            </div>

        <Link href="/" class="underline">Home</Link>
    </div>
</template>
