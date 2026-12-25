import type { ComputedRef } from 'vue';
import { computed } from 'vue';

export type Permission = {
    id: number;
    name: string;
};

export function usePermissionGroups(permissions: ComputedRef<Permission[]>) {
    return computed(() => {
        const groups: Record<string, Permission[]> = {};

        for (const permission of permissions.value) {
            const group = permission.name.split('.')[0];
            const title = group.charAt(0).toUpperCase() + group.slice(1);

            if (!groups[title]) {
                groups[title] = [];
            }

            groups[title].push(permission);
        }

        return Object.fromEntries(
            Object.entries(groups).sort(([firstGroup], [secondGroup]) =>
                firstGroup.localeCompare(secondGroup),
            ),
        );
    });
}
