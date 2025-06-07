<script>
import axios from 'axios';
import PageIndex from "../core/page-index.vue";

export default {
    components: { PageIndex },
    data() {
        return {
            checkInId: '',
            checkOutId: '',
            totalCheckIns: 0,
            totalCheckOuts: 0,
            isProcessing: false,
            checkInChildren: [],
            checkOutChildren: [],
            showCheckInChildren: false,
            showCheckOutChildren: false,
            selectedCheckInChildren: [],
            selectedCheckOutChildren: [],
            searchTimeout: null
        }
    },
    methods: {
        // Search for children linked to guardian's national ID with debounce
        async searchChildrenByGuardianId(nationalId, type) {
            if (!nationalId.trim()) {
                this.hideChildrenDropdown(type);
                return;
            }

            try {
                const response = await axios.get(`/api/v1/guardians/${nationalId}/children`);

                if (type === 'checkin') {
                    this.checkInChildren = response.data.children.map(child => ({
                        ...child,
                        is_present: child.current_status === 'present'
                    }));
                    this.showCheckInChildren = true;
                } else {
                    // Only show children who are currently present for checkout
                    this.checkOutChildren = response.data.children
                        .filter(child => child.current_status === 'present')
                        .map(child => ({
                            ...child,
                            is_present: true
                        }));
                    this.showCheckOutChildren = this.checkOutChildren.length > 0;
                }
            } catch (error) {
                this.hideChildrenDropdown(type);
                if (error.response?.status === 404) {
                    this.$toast.error("Guardian not found");
                } else {
                    this.$toast.error("Error fetching children data");
                }
            }
        },

        // Handle bulk check-in
        async handleCheckIn() {
            if (this.selectedCheckInChildren.length === 0) {
                this.$toast.warning("Please select at least one child");
                return;
            }

            this.isProcessing = true;
            try {
                await axios.post('/api/v1/attendance/checkin', {
                    guardian_national_id: this.checkInId,
                    child_ids: this.selectedCheckInChildren.map(c => c.id)
                });
                alert('✅ Checked in successfully!');
                this.$toast.success(`${this.selectedCheckInChildren.length} children checked in`);

                // Optimistically update totals immediately
                this.totalCheckIns += this.selectedCheckInChildren.length;

                this.resetCheckInForm();
                await this.refreshData();
            } catch (error) {

                this.$toast.error(error.response?.data?.message || 'Check-in failed');
            } finally {
                alert('❌ Already checked in');
                this.isProcessing = false;
            }
        },


        // Handle bulk check-out
        async handleCheckOut() {
            if (this.selectedCheckOutChildren.length === 0) {
                this.$toast.warning("Please select at least one child");
                return;
            }

            this.isProcessing = true;
            try {
                const response = await axios.post('/api/v1/attendance/checkout', {
                    guardian_national_id: this.checkOutId,
                    child_ids: this.selectedCheckOutChildren.map(c => c.id)

                });
                alert('✅ Checked out successfully!');

                this.$toast.success(`${this.selectedCheckOutChildren.length} checked out`);
                this.resetCheckOutForm();
                this.refreshData();
            } catch (error) {

                this.$toast.error(error.response?.data?.message || 'Check-out failed');
            } finally {
                alert('❌ CheckOut failed');
                this.isProcessing = false;
            }
        },

        // Utility methods
        toggleChildSelection(child, type) {
            const selectedArray = type === 'checkin'
                ? this.selectedCheckInChildren
                : this.selectedCheckOutChildren;

            const index = selectedArray.findIndex(c => c.id === child.id);
            if (index > -1) {
                selectedArray.splice(index, 1);
            } else {
                selectedArray.push(child);
            }
        },

        isChildSelected(child, type) {
            return (type === 'checkin'
                    ? this.selectedCheckInChildren
                    : this.selectedCheckOutChildren
            ).some(c => c.id === child.id);
        },

        hideChildrenDropdown(type) {
            if (type === 'checkin') {
                this.showCheckInChildren = false;
                this.checkInChildren = [];
                this.selectedCheckInChildren = [];
            } else {
                this.showCheckOutChildren = false;
                this.checkOutChildren = [];
                this.selectedCheckOutChildren = [];
            }
        },

        resetCheckInForm() {
            this.checkInId = '';
            this.hideChildrenDropdown('checkin');
        },

        resetCheckOutForm() {
            this.checkOutId = '';
            this.hideChildrenDropdown('checkout');
        },

        async refreshData() {
            await this.loadStatistics();
            this.$refs.pageIndex?.refresh();
        },

        async loadStatistics() {
            try {
                const response = await axios.get('/api/v1/attendance/statistics/today');
                this.totalCheckIns = response.data.total_checkins || 0;
                this.totalCheckOuts = response.data.total_checkouts || 0;
            } catch (error) {
                console.error("Failed to load statistics", error);
            }
        },

        formatDuration(checkIn, checkOut) {
            if (!checkIn || !checkOut) return 'N/A';

            const start = new Date(`2000-01-01T${checkIn}`);
            const end = new Date(`2000-01-01T${checkOut}`);
            const diff = Math.abs(end - start);

            const hours = Math.floor(diff / 3600000);
            const minutes = Math.floor((diff % 3600000) / 60000);

            return `${hours}h ${minutes}m`;
        }
    },
    mounted() {
        this.loadStatistics();
    }
}
</script>
<!--<h2 class="text-center my-4 text-primary">UFIC Sunday School Attendance System</h2>-->

<template>


    <div>
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ totalCheckIns }}</h4>
                                <p class="mb-0">Today's Check-ins</p>
                            </div>
                            <i class="mdi mdi-login mdi-36px"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ totalCheckOuts }}</h4>
                                <p class="mb-0">Today's Check-outs</p>
                            </div>
                            <i class="mdi mdi-logout mdi-36px"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ totalCheckIns - totalCheckOuts }}</h4>
                                <p class="mb-0">Currently Present</p>
                            </div>
                            <i class="mdi mdi-account-group mdi-36px"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Check-in/Check-out Cards -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="mdi mdi-login me-2"></i>Check In</h5>
                        <small v-if="selectedCheckInChildren.length > 0" class="badge bg-white text-primary">
                            {{ selectedCheckInChildren.length }} selected
                        </small>
                    </div>
                    <div class="card-body">
                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class="mdi mdi-account-search"></i></span>
                            <input
                                type="text"
                                v-model="checkInId"
                                @input="searchChildrenByGuardianId(checkInId, 'checkin')"
                                class="form-control"
                                placeholder="Guardian National ID"
                                :disabled="isProcessing"
                            >
                            <button
                                class="btn btn-outline-secondary"
                                type="button"
                                @click="resetCheckInForm"
                                :disabled="isProcessing"
                            >
                                <i class="mdi mdi-close"></i>
                            </button>
                        </div>

                        <div v-if="showCheckInChildren" class="border rounded p-2 mb-3 bg-light">
                            <div class="max-height-300 overflow-auto">
                                <div
                                    v-for="child in checkInChildren"
                                    :key="child.id"
                                    class="child-item d-flex align-items-center p-2 rounded mb-1 cursor-pointer"
                                    :class="{ 'bg-primary text-white': isChildSelected(child, 'checkin') }"
                                    @click="toggleChildSelection(child, 'checkin')"
                                >
                                    <div class="form-check me-2">
                                        <input
                                            type="checkbox"
                                            class="form-check-input"
                                            :checked="isChildSelected(child, 'checkin')"
                                            @click.stop
                                        >
                                    </div>
<!--                                    <img-->
<!--                                        :src="child.photo || '/images/default-child.png'"-->
<!--                                        class="rounded-circle me-2"-->
<!--                                        width="40"-->
<!--                                        height="40"-->
<!--                                    >-->
                                    <div>
                                        <strong>{{ child.full_name }}</strong>
                                        <div class="small">
                                            <span class="me-2">Age: {{ child.age }}</span>
                                            <span :class="`badge ${child.is_present ? 'bg-warning' : 'bg-success'}`">
                        {{ child.is_present ? 'Present' : 'Available' }}
                      </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button
                            class="btn btn-primary w-100"
                            @click="handleCheckIn"
                            :disabled="isProcessing || selectedCheckInChildren.length === 0"
                        >
                            <i class="mdi mdi-login me-1"></i>
                            {{ isProcessing ? 'Processing...' : 'Check In' }}
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="mdi mdi-logout me-2"></i>Check Out</h5>
                        <small v-if="selectedCheckOutChildren.length > 0" class="badge bg-white text-success">
                            {{ selectedCheckOutChildren.length }} selected
                        </small>
                    </div>
                    <div class="card-body">
                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class="mdi mdi-account-search"></i></span>
                            <input
                                type="text"
                                v-model="checkOutId"
                                @input="searchChildrenByGuardianId(checkOutId, 'checkout')"
                                class="form-control"
                                placeholder="Guardian National ID"
                                :disabled="isProcessing"
                            >
                            <button
                                class="btn btn-outline-secondary"
                                type="button"
                                @click="resetCheckOutForm"
                                :disabled="isProcessing"
                            >
                                <i class="mdi mdi-close"></i>
                            </button>
                        </div>

                        <div v-if="showCheckOutChildren" class="border rounded p-2 mb-3 bg-light">
                            <div v-if="checkOutChildren.length === 0" class="text-center py-3 text-muted">
                                <i class="mdi mdi-information-outline me-1"></i>
                                No children currently present
                            </div>
                            <div v-else class="max-height-300 overflow-auto">
                                <div
                                    v-for="child in checkOutChildren"
                                    :key="child.id"
                                    class="child-item d-flex align-items-center p-2 rounded mb-1 cursor-pointer"
                                    :class="{ 'bg-success text-white': isChildSelected(child, 'checkout') }"
                                    @click="toggleChildSelection(child, 'checkout')"
                                >
                                    <div class="form-check me-2">
                                        <input
                                            type="checkbox"
                                            class="form-check-input"
                                            :checked="isChildSelected(child, 'checkout')"
                                            @click.stop
                                        >
                                    </div>
<!--                                    <img-->
<!--                                        :src="child.photo || '/images/default-child.png'"-->
<!--                                        class="rounded-circle me-2"-->
<!--                                        width="40"-->
<!--                                        height="40"-->
<!--                                    >-->
                                    <div>
                                        <strong>{{ child.full_name }}</strong>
                                        <div class="small">
                                            <span class="me-2">Age: {{ child.age }}</span>
                                            <span class="badge bg-primary">Present</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button
                            class="btn btn-success w-100"
                            @click="handleCheckOut"
                            :disabled="isProcessing || selectedCheckOutChildren.length === 0"
                        >
                            <i class="mdi mdi-logout me-1"></i>
                            {{ isProcessing ? 'Processing...' : 'Check Out' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Records Table -->
        <page-index
            ref="pageIndex"
            url="/api/v1/attendance"
            prefix="attendance"
            name="Attendance Records"
        >
            <template #actions>
                <router-link to="/child/create" class="btn btn-primary">
                    <i class="mdi mdi-plus me-1"></i> New Child
                </router-link>
            </template>

            <template #filters="{ filters }">
                <div class="row g-2">
                    <div class="col-md-3">
                        <select v-model="filters.status" class="form-select">
                            <option :value="null">All Statuses</option>
                            <option value="present">Present</option>
                            <option value="checked_out">Checked Out</option>
                            <option value="absent">Absent</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input
                            type="date"
                            v-model="filters.date"
                            class="form-control"
                            placeholder="Filter by date"
                        >
                    </div>
                    <div class="col-md-6">
                        <input
                            type="text"
                            v-model="filters.search"
                            class="form-control"
                            placeholder="Search children or guardians..."
                        >
                    </div>
                </div>
            </template>

            <template #table-header>
                <th>Child</th>
                <th>Guardian</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
                <th>Duration</th>
                <th>Actions</th>
            </template>

            <template #table-row="{ row }">
                <td>
                    <div class="d-flex align-items-center">
<!--                        <img-->
<!--                            :src="row.child?.photo || '/images/default-child.png'"-->
<!--                            class="rounded-circle me-2"-->
<!--                            width="40"-->
<!--                            height="40"-->
<!--                        >-->
                        <div>
                            <strong>{{ row.child?.full_name }}</strong>
                            <div class="small text-muted">Age: {{ row.child?.age }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div v-if="row.checked_by">
                        <strong>{{ row.guardian?.full_name || 'N/A' }}</strong>
                        <div class="small text-muted">
                            {{ row.guardian?.phone || '' }}
                        </div>
                    </div>
                    <span v-else class="text-muted">Not recorded</span>
                </td>
                <td>
                    <div v-if="row.check_in">
                        <strong>{{ $filters.time(row.check_in) }}</strong>
                        <div class="small text-muted">{{ $filters.date(row.date) }}</div>
                    </div>
                    <span v-else class="text-muted">-</span>
                </td>
                <td>
                    <div v-if="row.check_out">
                        <strong>{{ $filters.time(row.check_out) }}</strong>
                    </div>
                    <span v-else class="text-warning">Present</span>
                </td>
                <td>
          <span :class="`badge bg-${getStatusColor(row.status)}`">
            {{ row.status || 'N/A' }}
          </span>
                </td>
                <td>
                    {{ formatDuration(row.check_in, row.check_out) }}
                </td>
                <td>
                    <div class="d-flex">
                        <router-link
                            :to="`/attendance/${row.id}/view`"
                            class="btn btn-sm btn-outline-primary me-1"
                            title="View Details"
                        >
                            <i class="mdi mdi-eye"></i>
                        </router-link>
                        <router-link
                            v-if="row.child"
                            :to="`/child/${row.child.id}/edit`"
                            class="btn btn-sm btn-outline-secondary"
                            title="Edit Child"
                        >
                            <i class="mdi mdi-pencil"></i>
                        </router-link>
                    </div>
                </td>
            </template>
        </page-index>
    </div>
</template>

<style scoped>
.max-height-300 {
    max-height: 300px;
}

.child-item {
    transition: all 0.2s;
}

.child-item:hover {
    background-color: rgba(0,0,0,0.05);
}

.cursor-pointer {
    cursor: pointer;
}

.input-group-text {
    background-color: #f8f9fa;
}


</style>
