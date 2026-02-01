import { ref, onMounted, Ref } from 'vue';
import { fetchFromApi } from '@/services/api';

interface ApiResponse<T> {
    data: T[];
}

interface UsePropsOrApiOptions<TProps, TApi, TResult> {
    propsData: TProps[] | undefined;
    apiEndpoint: string | undefined;
    transformer: (apiItem: TApi) => TResult;
}

interface UsePropsOrApiReturn<T> {
    data: Ref<T[]>;
    isLoading: Ref<boolean>;
    error: Ref<string | null>;
}

export function usePropsOrApi<TProps, TApi, TResult = TProps>(
    options: UsePropsOrApiOptions<TProps, TApi, TResult>
): UsePropsOrApiReturn<TResult | TProps> {
    const { propsData, apiEndpoint, transformer } = options;

    const data = ref<(TResult | TProps)[]>(propsData ?? []) as Ref<(TResult | TProps)[]>;
    const isLoading = ref(false);
    const error = ref<string | null>(null);

    if (apiEndpoint) {
        onMounted(async () => {
            isLoading.value = true;
            error.value = null;

            try {
                const response = await fetchFromApi<ApiResponse<TApi>>(apiEndpoint);
                data.value = response.data.map(transformer);
            } catch (e) {
                error.value = e instanceof Error ? e.message : 'An error occurred';
                console.error('API fetch error:', e);
            } finally {
                isLoading.value = false;
            }
        });
    }

    return { data, isLoading, error };
}
