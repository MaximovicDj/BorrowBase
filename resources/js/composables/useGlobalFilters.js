import {ref, watch} from "vue";
import debounce from "lodash.debounce";
import {router} from "@inertiajs/vue3";

export function useGlobalFilters({
    name = '',
    status = 'all',
    role = '',
    category = ref(),
    perPage = 5,
    routePath,
    hasStatusFilter = true,
})
{
    const nameSearch = ref(name ?? '');
    const statusSearch = ref(status ?? '');
    const roleSearch = ref(role ?? '')
    const perPageNum = ref(perPage ?? 5)
    const fullRoute = routePath.index.url();

    watch(nameSearch, debounce(newNameSearch => {
        routerGet(fullRoute, {
            name: newNameSearch,
            ...(hasStatusFilter && statusSearch.value ? { status: statusSearch.value } : {} ),
            ...(roleSearch.value ? { roleSearch: roleSearch.value } : {} ),
            ...(category.value ? { category: category.value.id } : {} ),
            ...(perPageNum.value ? { perPage: perPageNum.value } : {} ),
        })
    }, 400))

    watch(statusSearch, (newStatusSearch => {
        routerGet(fullRoute, {
            status: newStatusSearch,
            ...(nameSearch.value ? { name: nameSearch.value }: {} ),
            ...(roleSearch.value ? { roleSearch: roleSearch.value } : {} ),
            ...(category.value ? { category: category.value.id } : {} ),
            ...(perPageNum.value ? { perPage: perPageNum.value } : {} ),
        })
    }))

    watch(roleSearch, (newRoleSearch => {
        routerGet(fullRoute, {
            roleSearch: newRoleSearch,
            ...(nameSearch.value ? { name: nameSearch.value} : {} ),
            ...(statusSearch.value ? { status: statusSearch.value } : {} ),
        })
    }))

    const searchByCategory = (value) => {
        routerGet(fullRoute, {
            category: value.id,
            ...(nameSearch.value ? { name: nameSearch.value } : {} ),
            ...(statusSearch.value ? { status: statusSearch.value } : {} )
        })
    }

    const changePage = (page) => {
        routerGet(fullRoute, {
            page: page,
            ...(statusSearch.value ? { status: statusSearch.value } : {} ),
            ...(nameSearch.value ? { name: nameSearch.value } : {} ),
            ...(roleSearch.value ? { roleSearch: roleSearch.value } : {} ),
            ...(category.value ? { category: category.value.id } : {} ),
            ...(perPageNum.value ? { perPage: perPageNum.value } : {} ),
        })
    }

    const changePerPage = (value) => {
        routerGet(fullRoute, {
            perPage: value,
            ...(statusSearch.value ? { status: statusSearch.value } : {} ),
            ...(nameSearch.value ? { name: nameSearch.value } : {} ),
            ...(roleSearch.value ? { roleSearch: roleSearch.value } : {} ),
            ...(category.value ? { category: category.value.id } : {} )
        })
    }

    const clearAllSearch = () => {
        const params = perPageNum.value ? { perPage: perPageNum.value } : {};
        router.get(fullRoute, params, {
            preserveState: false,
            preserveScroll: true,
            replace: true,
        });
    };

    const clearNameSearch = () => {
        nameSearch.value = ''
    }

    const routerGet = (path, data = {}) => {
        router.get(path, data, {
            preserveState: true,
            preserveScroll: true,
            replace: true
        })
    }

    return {
        nameSearch,
        statusSearch,
        roleSearch,
        perPageNum,
        clearAllSearch,
        clearNameSearch,
        changePage,
        searchByCategory,
        changePerPage
    }
}
