import { toast } from 'vue-sonner';
import { router } from '@inertiajs/vue3';

export function useModelActions(route) {
    const toggleStatus = (model) => {
        const modelName = model.modelName;

        router.post(
            route.toggle.status.url(model),
            {},
            {
                onSuccess: () => {
                    toast.success(
                        modelName +
                            (!model.status ? ' activated' : ' deactivated'),
                    );
                },
                preserveState: true,
                preserveScroll: true,
            },
        );
    };

    return {
        toggleStatus,
    };
}
