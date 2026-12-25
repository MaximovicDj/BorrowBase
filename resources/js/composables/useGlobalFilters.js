import { router } from '@inertiajs/vue3';
import debounce from 'lodash.debounce';
import { onUnmounted, ref, watch } from 'vue';

export function useGlobalFilters({
    name = '',
    status = '',
    role = '',
    category = ref(),
    perPage = 0,
    routePath,
}) {
    const nameSearch = ref(name ?? '');
    const statusSearch = ref(status ?? '');
    const roleSearch = ref(role ?? '');
    const perPageNum = ref(perPage);
    const url = routePath.index.url();

    function visit(overrides = {}) {
        searchByName.cancel();
        router.get(
            url,
            {
                ...(nameSearch.value && { name: nameSearch.value }),
                ...(statusSearch.value && { status: statusSearch.value }),
                ...(roleSearch.value && { roleSearch: roleSearch.value }),
                ...(category.value && { category: category.value.id }),
                ...(perPageNum.value && { perPage: perPageNum.value }),
                ...overrides,
            },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    }

    const searchByName = debounce(() => visit(), 400);
    watch(nameSearch, searchByName);
    watch([statusSearch, roleSearch], () => visit());
    onUnmounted(() => searchByName.cancel());

    function clearAllSearch() {
        searchByName.cancel();
        router.get(url, perPageNum.value ? { perPage: perPageNum.value } : {}, {
            preserveState: false,
            preserveScroll: true,
            replace: true,
        });
    }

    return {
        nameSearch,
        statusSearch,
        roleSearch,
        perPageNum,
        clearAllSearch,
        clearNameSearch: () => {
            nameSearch.value = '';
        },
        changePage: (page) => visit({ page }),
        searchByCategory: (value) => visit({ category: value?.id }),
        changePerPage: (value) => visit({ perPage: value }),
    };
}
