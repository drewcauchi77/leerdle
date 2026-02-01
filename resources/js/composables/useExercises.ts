import { usePropsOrApi } from '@/composables/usePropsOrApi';

export interface Exercise {
    id: number;
    title: string;
    description: string;
    format: string | number;
    language: string | number;
    subject: string | number;
    level: string | number;
    available_at: string;
    created_at: string;
    updated_at: string;
}

interface ExerciseApiItem {
    type: string;
    id: number;
    attributes: {
        title: string;
        description: string;
        format: string;
        language: string;
        subject: string;
        level: string;
        availableAt: string;
        createdAt: string;
        updatedAt: string;
    };
}

function transformExercise(apiItem: ExerciseApiItem): Exercise {
    return {
        id: apiItem.id,
        title: apiItem.attributes.title,
        description: apiItem.attributes.description,
        format: apiItem.attributes.format,
        language: apiItem.attributes.language,
        subject: apiItem.attributes.subject,
        level: apiItem.attributes.level,
        available_at: apiItem.attributes.availableAt,
        created_at: apiItem.attributes.createdAt,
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
