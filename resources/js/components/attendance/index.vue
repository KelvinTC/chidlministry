<script>
import PageIndex from "../core/page-index.vue";
import Can from "../core/can.vue";

export default {
    components: { Can, PageIndex }
};
</script>

<template>


    <page-index url="/attendance" prefix="attendance" name="Attendance">
        <!-- Action Button -->
        <template #actions>
            <router-link to="/attendance/today" class="btn btn-primary ms-2">
                Today’s Records
            </router-link>
        </template>

        <!-- Filters -->
        <template #filters="{ filters }">
            <div class="me-2">
                <select v-model="filters['status']" class="form-select">
                    <option :value="undefined">All Statuses</option>
                    <option value="present">Present</option>
                    <option value="checked_out">Checked Out</option>
                </select>
            </div>
        </template>

        <!-- Sorting -->
        <template #sort>
            <option value="date">Date</option>
            <option value="check_in">Check In</option>
            <option value="check_out">Check Out</option>
        </template>

        <!-- Table Header -->
        <template #table-header>
            <th>#</th>
            <th>Child</th>
            <th>Guardian(s)</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Status</th>
            <th>Date</th>
            <th class="text-center">Actions</th>
        </template>

        <!-- Table Row -->
        <template #table-row="{ row }">
            <td>#{{ row.id }}</td>

            <td>
                {{ row.child?.first_name }} {{ row.child?.last_name }}
            </td>

            <td>
                <ul class="list-unstyled mb-0">
                    <li v-for="guardian in row.child?.guardians" :key="guardian.id">
                        {{ guardian.first_name }} {{ guardian.last_name }}
                    </li>
                </ul>
            </td>

            <td>
                {{ row.check_in ? $filters.time(row.check_in) : '—' }}
            </td>

            <td>
                {{ row.check_out ? $filters.time(row.check_out) : '—' }}
            </td>

            <td>
                <i :class="['mdi', 'mdi-circle', row.status === 'checked_out' ? 'text-danger' : 'text-success']"></i>
                {{ row.status }}
            </td>

            <td>
                {{ $filters.date_limit(row.date) }}
            </td>

            <td class="text-center">
                <router-link :to="`/attendance/${row.id}/view`" class="action-icon text-primary">
                    <i class="mdi mdi-eye mdi-24px" />
                </router-link>
            </td>
        </template>
    </page-index>
</template>
