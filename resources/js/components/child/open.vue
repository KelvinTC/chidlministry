<script>
import PageOpen from "../core/page-open.vue";
import Can from "../core/can.vue";
export default {
    name: "child-open",
    components: {Can, PageOpen},
}
</script>
<template>
    <page-open>
        <template #create>
            <router-link exact :to="`/child/open/create`" class="side-nav-link px-4 py-2 d-flex align-items-center" exact-active-class="open-link-active">
                <i class="mdi mdi-plus  me-2"></i> <span> New Child </span>
            </router-link>
        </template>
        <template #links>
            <router-link exact :to="`/child/${$route.params.id}/view`" class="side-nav-link px-4 py-2 d-flex align-items-center" exact-active-class="open-link-active">
                <i class="mdi mdi-eye me-2"></i> <span> View </span>
            </router-link>
            <router-link exact  :to="`/child/${$route.params.id}/edit`"  class="side-nav-link  px-4 py-2 d-flex align-items-center"  exact-active-class="open-link-active">
                <i class="mdi mdi-square-edit-outline me-2"></i> Edit
            </router-link>

        </template>
    </page-open>
</template>

