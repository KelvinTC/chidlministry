<script>
import PageIndex from "../core/page-index.vue";
import Can from "../core/can.vue";
export default {
    components: {Can, PageIndex}
}
</script>
<template>
    <page-index url="/guardian" prefix="guardians" name="Guardian">
        <template #actions>
            <router-link to="/guardian/open/create" class="btn btn-primary ms-2">New Guardian</router-link>
        </template>
        <template #filters="{ filters , data }">
            <div class="">
<!--                <div class="me-2">-->
<!--                    <select v-model="filters['status']" class="form-select">-->
<!--                        <option :value="undefined">Choose Mode</option>-->
<!--                        <option :value="1">Activated</option>-->
<!--                        <option :value="false">Deactivated</option>-->
<!--                    </select>-->
<!--                </div>-->
            </div>
        </template>
        <template #sort>
            <option value="created_at">Created</option>
            <option value="updated_at">Updated</option>
        </template>
        <template #table-header>
            <th></th>

            <th class="text-center"></th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>National ID</th>
            <th>Phone</th>
            <th>Address</th>
            <th class="text-center"></th>
        </template>
        <template #table-row="{ row , data }">
            <td>
                <span class="text-primary">#{{ row.id }}</span>
            </td>
            <td>
                <div v-if="row.logo">
                    <img :src="data.row.logo.small" style="width:60px;" alt="" class="img-thumbnail">
                </div>
                <div v-else class="avatar-sm">
                    <span class="avatar-title bg-light text-dark font-15 rounded-circle">
                        <strong>{{ row.avatar_name }}</strong>
                    </span>
                </div>
            </td>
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
<!--            <td>-->
<!--                <i :class="['mdi mdi-square' , row.status ? 'text-success' : 'text-danger']"></i>-->
<!--            </td>-->
<!--            <td>-->
<!--                Created : <strong>{{ $filters.date_limit(row.created_at) }}</strong> <br>-->
<!--                Updated : <strong>{{ $filters.date_limit(row.updated_at) }}</strong> <br>-->
<!--            </td>-->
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
