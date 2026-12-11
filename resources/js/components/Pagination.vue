<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    liste: { type: Object, required: true }, 
});

</script>

<template>
    <nav v-if="liste.last_page > 1" class="pager" aria-label="Pagination">
        <Link v-if="liste.prev_page_url" :href="liste.prev_page_url" class="button outline" preserve-scroll preserve-state>
            Précédent
        </Link>
        <span v-else class="button outline pager-off" aria-disabled="true">Précédent</span>

        <span class="pager-info">Page {{ liste.current_page }} sur {{ liste.last_page }} · {{ liste.total }} résultat(s)</span>

        <Link v-if="liste.next_page_url" :href="liste.next_page_url" class="button outline" preserve-scroll preserve-state>
            Suivant
        </Link>
        <span v-else class="button outline pager-off" aria-disabled="true">Suivant</span>
    </nav>
</template>