import { usePropsOrApi } from '@/composables/usePropsOrApi';

export interface Exercise {
    available_at: string;
    created_at: string;
    description: string;
    format: string;
    id: number;
    is_available: boolean;
    language: string;
    level: string;
    subject: string;
    title: string;
    updated_at: string;
}

interface ExerciseApiItem {
    type: string;
    id: number;
    attributes: {
        availableAt: string;
        createdAt: string;
        description: string;
        format: string;
        isAvailable: boolean;
        language: string;
        level: string;
        subject: string;
        title: string;
        updatedAt: string;
    };
}

function transformExercise(apiItem: ExerciseApiItem): Exercise {
    return {
        available_at: apiItem.attributes.availableAt,
        created_at: apiItem.attributes.createdAt,
        description: apiItem.attributes.description,
        format: apiItem.attributes.format,
        id: apiItem.id,
        is_available: apiItem.attributes.isAvailable,
        title: apiItem.attributes.title,
        language: apiItem.attributes.language,
        subject: apiItem.attributes.subject,
        level: apiItem.attributes.level,
        updated_at: apiItem.attributes.updatedAt,
    };
}

interface UseExercisesProps {
    exercises?: Exercise[];
    apiEndpoint?: string;
}

export function useExercises(props: UseExercisesProps) {
    return usePropsOrApi<Exercise, ExerciseApiItem, Exercise>({
        propsData: props.exercises,
        apiEndpoint: props.apiEndpoint,
        transformer: transformExercise,
    });
}
