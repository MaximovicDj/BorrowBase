<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';
import DeleteAlert from '@/components/DeleteAlert.vue';
import { Button } from '@/components/ui/button';
import { usePermissions } from '@/composables/usePermissions';

const props = defineProps<{
    resource: 'categories' | 'equipment';
    name: string;
    url: string;
    iconOnly?: boolean;
}>();

const { can, permissions } = usePermissions();
const canDelete = computed(() =>
    can(
        props.resource === 'categories'
            ? permissions.CategoryDelete
            : permissions.EquipmentDelete,
    ),
);
const label = computed(() =>
    props.resource === 'categories' ? 'Category' : 'Equipment',
);
const open = ref(false);
const deleting = ref(false);

function deleteItem() {
    if (deleting.value) return;

    deleting.value = true;
    router.delete(props.url, {
        preserveScroll: 'errors',
        onError: (errors) => {
            toast.error(errors.delete ?? 'Unable to delete this item.');
        },
        onSuccess: ({ props }) => {
            if (props.flash.success) toast.success(props.flash.success);
        },
        onFinish: () => {
            deleting.value = false;
        },
    });
}
</script>

<template>
    <div v-if="canDelete" class="inline-flex align-middle">
        <button
            v-if="iconOnly"
            type="button"
            class="cursor-pointer text-red-500 hover:text-red-800"
            :aria-label="'Delete ' + name"
            :disabled="deleting"
            @click="open = true"
        >
            <Trash2 :size="20" />
        </button>
        <Button
            v-else
            type="button"
            variant="destructive"
            :disabled="deleting"
            @click="open = true"
        >
            Delete {{ label }}
        </Button>

        <DeleteAlert
            v-model:open="open"
            :table="label.toLowerCase() + ' “' + name + '”'"
            @delete="deleteItem"
        />
    </div>
</template>
