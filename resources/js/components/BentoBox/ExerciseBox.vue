<script lang="ts" setup>
import { type Exercise } from '@/composables/useExercises';
import { show } from '@/actions/App/Http/Controllers/ExerciseController';
import { Link } from '@inertiajs/vue3';

defineProps<{
    language: string;
    format: string;
    subject: string;
    exercise: Exercise;
}>();
</script>

<template>
    <article class="group relative bg-white border-2 border-zinc-200 hover:border-[#C45D3A] transition-all duration-300 shadow-[4px_4px_0px_0px_rgba(0,0,0,0.05)] hover:shadow-[6px_6px_0px_0px_rgba(196,93,58,0.15)]">
        <div class="absolute -top-5 left-6 bg-[#C45D3A] text-white px-5 py-2 font-black text-xl tracking-tight">
            {{ exercise.id }}
        </div>

        <div class="absolute top-5 right-6 flex items-center gap-2">
            <template v-if="true">
                <span class="text-[10px] uppercase tracking-widest text-zinc-400 font-medium">Ready</span>
                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
            </template>
            <template v-else>
                <span class="text-[10px] uppercase tracking-widest text-zinc-400 font-medium">Locked</span>
                <svg class="w-4 h-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </template>
        </div>

        <div class="p-8 pt-12">
            <div class="flex flex-wrap gap-2 mb-5">
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-zinc-100 text-[11px] uppercase tracking-wider text-zinc-600 font-medium rounded-full">
                <svg class="w-3 h-3 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                {{ exercise.format }}
              </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-zinc-100 text-[11px] uppercase tracking-wider text-zinc-600 font-medium rounded-full">
                🇳🇱 {{ exercise.language }}
              </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#C45D3A]/10 text-[11px] uppercase tracking-wider text-[#C45D3A] font-bold rounded-full">
                {{ exercise.level }}
              </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-zinc-100 text-[11px] uppercase tracking-wider text-zinc-600 font-medium rounded-full">
                {{ exercise.subject }}
              </span>
            </div>

            <h2 class="text-2xl font-bold text-zinc-900 mb-2 group-hover:text-[#C45D3A] transition-colors capitalize">
                {{ exercise.title }}
            </h2>

            <p class="text-zinc-500 text-sm mb-8">
                {{ exercise.description }}
            </p>

            <!-- Action area -->
            <div class="flex items-center justify-between pt-6 border-t border-zinc-100">
              <span class="text-[11px] text-zinc-400 uppercase tracking-wider font-medium">
                Jan 25, 2026
              </span>
                <Link :href="show({ language: language, format: format, subject: subject, exerciseId: exercise.id })" as="button" class="group/btn relative px-7 py-3 bg-[#C45D3A] text-white font-bold uppercase tracking-wider text-sm hover:bg-[#A84D2E] transition-colors">
                <span class="relative z-10 flex items-center gap-2">
                  Begin
                  <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                  </svg>
                </span>
                </Link>
            </div>
        </div>
    </article>
</template>
