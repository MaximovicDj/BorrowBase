import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import routes from '@/routes/equipment_units';
import type { EquipmentUnit } from '@/types';

export function useEquipmentUnitActions() {
    const pendingDelete = ref<EquipmentUnit>();
    const open = ref(false);

    function confirmDelete(unit: EquipmentUnit) {
        pendingDelete.value = unit;
        open.value = true;
    }

    function deleteUnit() {
        if (!pendingDelete.value) return;
        router.delete(routes.destroy.url(pendingDelete.value.id), {
            onSuccess: ({ props }) => {
                if (props.flash.success) toast.success(props.flash.success);
            },
        });
    }

    return { open, pendingDelete, confirmDelete, deleteUnit };
}
