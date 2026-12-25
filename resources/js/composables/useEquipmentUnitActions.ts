import { router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';
import routes from '@/routes/equipment_units';
import type { EquipmentUnit } from '@/types';

export function useEquipmentUnitActions() {
    const page = usePage();
    const permissions = computed(
        () => new Set(page.props.auth.permissions.map(({ name }) => name)),
    );
    const can = (action: 'view' | 'create' | 'update' | 'delete') =>
        permissions.value.has('equipment_units.' + action);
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

    return { can, open, pendingDelete, confirmDelete, deleteUnit };
}
