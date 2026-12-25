<script setup lang="ts">
import {
    Pagination,
    PaginationContent,
    PaginationEllipsis,
    PaginationItem,
    PaginationNext,
    PaginationPrevious,
} from '@/components/ui/pagination';

import type { PaginationMeta } from '@/types';

defineProps<{ meta: PaginationMeta }>();

const emit = defineEmits(['changePage']);

const handlePageChange = (page: number) => {
    emit('changePage', page);
};
</script>

<template>
    <Pagination
        @update:page="handlePageChange"
        :items-per-page="meta.per_page"
        :total="meta.total"
        :page="meta.current_page"
        meta="pagination"
        showEdges
        :sibling-count="1"
    >
        <PaginationContent v-slot="{ items }">
            <PaginationPrevious />
            <template v-for="(item, index) in items" :key="index">
                <PaginationItem
                    v-if="item.type === 'page'"
                    :value="item.value"
                    :is-active="item.value === meta.current_page"
                >
                    {{ item.value }}
                </PaginationItem>
            </template>
            <PaginationEllipsis :index="4" />
            <PaginationNext />
        </PaginationContent>
    </Pagination>
</template>
