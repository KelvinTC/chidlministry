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

            // Add debounce to prevent rapid API calls
            if (this.searchTimeout) {
                clearTimeout(this.searchTimeout);
            }

            this.searchTimeout = setTimeout(async () => {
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
            }, 500); // 500ms debounce delay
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
                alert('❌ Already checked in');
                this.$toast.error(error.response?.data?.message || 'Check-in failed');
            } finally {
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

<template>

    <div>
        <qrcode-stream @detect="onScan" @init="onInitError" />
        <button v-if="scannedCode" @click="submitQr">Check In via QR</button>
    </div>

    <div class="text-center my-4">
        <!-- Add your logo here - replace src with your actual logo path -->
        <img src="/images/ufic.png" alt="SM System Logo" style="max-height: 80px; margin-bottom: 20px;">
        <h2 class="text-primary">UFIC Sunday School Attendance  System</h2>
    </div>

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

                        <!-- Check-in Children Dropdown -->
                        <div v-if="showCheckInChildren" class="border rounded p-2 mb-3 bg-light" style="z-index: 1000;">
                            <div class="max-height-300 overflow-auto">
                                <div v-if="checkInChildren.length === 0" class="text-center py-3 text-muted">
                                    <i class="mdi mdi-information-outline me-1"></i>
                                    No children found for this guardian
                                </div>
                                <div
                                    v-for="child in checkInChildren"
                                    v-else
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

                        <!-- Check-out Children Dropdown -->
                        <div v-if="showCheckOutChildren" class="border rounded p-2 mb-3 bg-light" style="z-index: 1000;">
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

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="mdi mdi-rocket-launch me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-center gap-3">
                            <router-link to="/child/open/create" class="btn btn-primary btn-lg">
                                <i class="mdi mdi-baby-face-outline me-2"></i> Add New Child
                            </router-link>
                            <router-link to="/guardian/create" class="btn btn-success btn-lg">
                                <i class="mdi mdi-account-plus me-2"></i> Add New Guardian
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped>
/* Direct color definitions instead of variables */
.max-height-300 {
    max-height: 300px;
    overflow-y: auto;
}

/* Gold colors */
.bg-gold { background-color: #FFD700; }
.bg-gold-light { background-color: #FFE44D; }
.bg-gold-dark { background-color: #C9B000; }
.text-gold { color: #FFD700; }
.border-gold { border-color: #FFD700; }

/* Purple colors */
.bg-purple { background-color: #6A0DAD; }
.bg-purple-light { background-color: #9C27B0; }
.bg-purple-dark { background-color: #4B0082; }
.text-purple { color: #6A0DAD; }
.border-purple { border-color: #6A0DAD; }

/* Light backgrounds */
.bg-light-purple { background-color: rgba(106, 13, 173, 0.1); }
.bg-light-gold { background-color: rgba(255, 215, 0, 0.1); }

/* Buttons */
.btn-gold {
    background-color: #FFD700;
    color: #000;
    border-color: #C9B000;
}
.btn-gold:hover {
    background-color: #C9B000;
    color: #000;
}

.btn-purple {
    background-color: #6A0DAD;
    color: #fff;
    border-color: #4B0082;
}
.btn-purple:hover {
    background-color: #4B0082;
    color: #fff;
}

.btn-outline-gold {
    color: #C9B000;
    border-color: #C9B000;
}
.btn-outline-gold:hover {
    background-color: #FFD700;
    color: #000;
}

.btn-outline-purple {
    color: #4B0082;
    border-color: #4B0082;
}
.btn-outline-purple:hover {
    background-color: #6A0DAD;
    color: #fff;
}

/* Cards */
.stat-card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-5px);
}

.operation-card {
    border: 1px solid rgba(0,0,0,0.1);
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

/* Logo */
.logo-container {
    padding: 15px;
    background: linear-gradient(135deg, #4B0082 0%, #FFD700 100%);
    border-radius: 50%;
    display: inline-block;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.logo-img {
    height: 80px;
    width: 80px;
    object-fit: contain;
}

.system-title {
    color: #4B0082;
    font-weight: 700;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    margin-top: 15px;
}

/* Child items */
.child-item {
    transition: all 0.2s;
}
.child-item:hover {
    transform: translateX(3px);
}

.cursor-pointer {
    cursor: pointer;
}

/* Badges */
.badge.bg-gold {
    background-color: #FFD700 !important;
    color: #000 !important;
}
.badge.bg-purple-dark {
    background-color: #4B0082 !important;
    color: #fff !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .logo-container {
        padding: 10px;
    }
    .logo-img {
        height: 60px;
        width: 60px;
    }
    .system-title {
        font-size: 1.5rem;
    }
}

/* Input groups */
.input-group-text.bg-purple-light {
    background-color: #9C27B0;
    color: white;
}
.input-group-text.bg-gold-light {
    background-color: #FFE44D;
    color: #000;
}
</style>
