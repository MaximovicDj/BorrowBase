import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function usePermissions() {
    const page = usePage();
    const permissions = page.props.auth.permissionNames;
    const granted = computed(
        () => new Set(page.props.auth.permissions.map(({ name }) => name)),
    );

    function can(permission: string): boolean {
        return granted.value.has(permission);
    }

    return { can, permissions };
}
