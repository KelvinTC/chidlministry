<script>
import PageOpen from "../core/page-open.vue";
import Can from "../core/can.vue";
export default {
    name: "user-open",
    components: {Can, PageOpen},
}
</script>
<template>
    <page-open>
        <template #create>
            <router-link exact :to="`/users/open/create`" class="side-nav-link px-4 py-2 d-flex align-items-center" exact-active-class="open-link-active">
                <i class="mdi mdi-plus  me-2"></i> <span> New User </span>
            </router-link>
        </template>
        <template #links>
            <router-link exact :to="`/users/${$route.params.id}/view`" class="side-nav-link px-4 py-2 d-flex align-items-center" exact-active-class="open-link-active">
                <i class="mdi mdi-eye me-2"></i> <span> View </span>
            </router-link>
            <router-link exact  :to="`/users/${$route.params.id}/edit`"  class="side-nav-link  px-4 py-2 d-flex align-items-center"  exact-active-class="open-link-active">
                <i class="mdi mdi-square-edit-outline me-2"></i> Edit
            </router-link>
            <router-link exact  :to="`/users/${$route.params.id}/gallery`" class="side-nav-link  px-4 py-2 d-flex align-items-center"  exact-active-class="open-link-active">
                <i class="mdi mdi-image me-2"></i>
                <span>Gallery</span>
            </router-link>
            <router-link exact  :to="`/users/${$route.params.id}/documents`" class="side-nav-link  px-4 py-2 d-flex align-items-center"  exact-active-class="open-link-active">
                <i class="mdi  mdi-file-document me-2"></i>
                <span>Documents</span>
            </router-link>
            <router-link exact  :to="`/users/${$route.params.id}/activity`" class="side-nav-link  px-4 py-2 d-flex align-items-center"  exact-active-class="open-link-active">
                <i class="mdi mdi-chart-line me-2"></i>
                <span>Activity</span>
            </router-link>
            <router-link exact  :to="`/users/${$route.params.id}/timeline`" class="side-nav-link  px-4 py-2 d-flex align-items-center"  exact-active-class="open-link-active">
                <i class="mdi mdi-clock-time-eleven-outline me-2"></i>
                <span>Timeline</span>
            </router-link>
        </template>
    </page-open>
</template>

