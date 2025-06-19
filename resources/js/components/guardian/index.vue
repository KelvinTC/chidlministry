<script>
import PageIndex from "../core/page-index.vue";
import Can from "../core/can.vue";
export default {
    components: {Can, PageIndex}
}
</script>
<template>
    <page-index url="/guardian" prefix="guardian" name="Guardian">
        <template #actions>
            <router-link to="/guardian/open/create" class="btn btn-primary ms-2">New Guardian</router-link>
        </template>
            <template #filters="{ filters , data }">
        </template>
        <template #sort>
            <option value="created_at">Created</option>
            <option value="updated_at">Updated</option>
        </template>
        <template #table-header>
<!--            <th></th>-->
<!--            <th class="text-center"></th>-->
            <th>First Name</th>
            <th>Last Name</th>
            <th>National ID</th>
            <th>Phone</th>
            <th>Address</th>
<!--            <th class="text-center"></th>-->
        </template>
        <template #table-row="{ row , data }">

            <td>
                {{ row.first_name }}
            </td>
            <td>
                {{ row.last_name }}
            </td>
            <td>
                {{ row.national_id }}
            </td>
            <td>
                {{ row.phone }}
            </td>
            <td>
                {{ row.address }}
            </td>
            <td>
                <router-link :to="`/guardian/${row.id}/edit`" class="action-icon text-primary me-2">
                    <i class="mdi mdi-square-edit-outline mdi-24px"/>
                </router-link>
                <router-link :to="`/guardian/${row.id}/view`" class="action-icon text-primary">
                    <i class="mdi mdi-eye mdi-24px"/>
                </router-link>
            </td>
        </template>
    </page-index>
</template>
