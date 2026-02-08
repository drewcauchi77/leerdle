<script lang="ts" setup>
import { type Exercise } from '@/composables/useExercises';
import { show } from '@/actions/App/Http/Controllers/ExerciseController';
import { Link } from '@inertiajs/vue3';

defineProps<{
    index: number;
    language: string;
    format: string;
    subject: string;
    exercise: Exercise;
}>();
</script>

<template>
    <section :class="['group relative bg-white border-2 transition-all duration-300', exercise.is_available
        ? 'border-zinc-200 hover:border-[#C45D3A] shadow-[4px_4px_0px_0px_rgba(0,0,0,0.05)] hover:shadow-[6px_6px_0px_0px_rgba(196,93,58,0.15)]'
        : 'border-zinc-200 hover:border-zinc-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,0.03)]']">
        <div :class="['absolute -top-5 left-6 px-5 py-2 font-black text-xl tracking-tight', exercise.is_available
            ? 'bg-[#C45D3A] text-white'
            : 'bg-zinc-300 text-zinc-600']">
            {{ index }}
        </div>

        <div class="absolute top-5 right-6 flex items-center gap-2">
            <template v-if="exercise.is_available">
                <span class="text-[10px] uppercase tracking-widest text-zinc-400 font-medium">Available</span>
                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
            </template>
            <template v-else>
                <span class="text-[10px] uppercase tracking-widest text-zinc-400 font-medium">Locked</span>
                <svg class="w-4 h-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </template>
        </div>

        <div :class="['p-8 pt-12', !exercise.is_available && 'opacity-60']">
            <div class="flex flex-wrap gap-2 mb-5">
                <span :class="['inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] uppercase tracking-wider font-medium rounded-full', exercise.is_available
                    ? 'bg-zinc-100 text-zinc-600'
                    : 'bg-zinc-100 text-zinc-500']">
                    <svg class="w-3 h-3 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    {{ exercise.format }}
                </span>

                <span :class="['inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] uppercase tracking-wider font-medium rounded-full', exercise.is_available
                    ? 'bg-zinc-100 text-zinc-600'
                    : 'bg-zinc-100 text-zinc-500']">
                    🇳🇱 {{ exercise.language }}
                </span>

                <span :class="['inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] uppercase tracking-wider font-bold rounded-full', exercise.is_available
                    ? 'bg-[#C45D3A]/10 text-[#C45D3A]'
                    : 'bg-zinc-100 text-zinc-500']">
                    {{ exercise.level }}
                </span>
                <span :class="['inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] uppercase tracking-wider font-medium rounded-full', exercise.is_available
                    ? 'bg-zinc-100 text-zinc-600'
                    : 'bg-zinc-100 text-zinc-500']">
                    {{ exercise.subject }}
                </span>
            </div>

            <h2 :class="['text-2xl font-bold mb-2 capitalize transition-colors', exercise.is_available
                ? 'text-zinc-900 group-hover:text-[#C45D3A]'
                : 'text-zinc-700']">
                {{ exercise.title }}
            </h2>

            <p :class="['text-sm mb-8', exercise.is_available ? 'text-zinc-500' : 'text-zinc-400']">
                {{ exercise.description }}
            </p>

            <div class="flex items-center justify-between pt-6 border-t border-zinc-100">
                <span class="text-[11px] text-zinc-400 uppercase tracking-wider font-medium">
                  {{ exercise.available_at }}
                </span>

                <Link v-if="exercise.is_available" :href="show({ language: language, format: format, subject: subject, exerciseId: exercise.id })"
                    class="group/btn relative px-7 py-3 bg-[#C45D3A] text-white font-bold uppercase tracking-wider text-sm hover:bg-[#A84D2E] transition-colors">
                    <span class="relative z-10 flex items-center gap-2">
                        Begin
                        <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </span>
                </Link>

                <button v-else disabled class="group/btn relative px-7 py-3 bg-zinc-200 text-zinc-500 font-bold uppercase tracking-wider text-sm cursor-not-allowed">
                    <span class="relative z-10 flex items-center gap-2">
                        Locked
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </span>
                </button>
            </div>
        </div>
    </section>
</template>
