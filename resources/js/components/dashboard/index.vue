<script>
import axios from 'axios';
import PageIndex from "../core/page-index.vue";
import { QrcodeStream } from 'vue-qrcode-reader';
import Toast from 'vue-toastification'
import 'vue-toastification/dist/index.css'
// const app = createApp(App)
// app.use(Toast)


export default {
    components: {PageIndex, QrcodeStream},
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
            searchTimeout: null,

            // --- QR Code Data Properties ---
            scannedCode: null,
            qrScanError: null,
            scanning: false, // Controls camera visibility and "Stop Scanning" button
            // --- End QR Code Data Properties ---

            // --- New properties for QR code generation/display ---
            qrSearchNationalId: '', // Binds to the input for searching guardian
            qrSearchedGuardian: null, // Stores the guardian object found by search
            qrCodeSvgBase64: null, // Stores the Base64 SVG string of the QR code
            showQrCodeDisplay: false, // Controls visibility of the QR code image area
            qrSearchTimeout: null, // For debouncing the search input
            qrSearchError: null, //
        }
    },
    methods: {
        // Safe toast notification helper
        notify(message, type = 'success') {
            if (this.$toast?.[type]) {
                this.$toast[type](message);
            } else if (this.$toast) {
                this.$toast(message); // Fallback to default toast
            } else {
                // Ultimate fallback to console and alert
                console[type === 'error' ? 'error' : 'log'](message);
                alert(`${type.toUpperCase()}: ${message}`);
            }
        },

        // --- QR Code Methods ---
        async onScan(detectedCodes) {
            if (detectedCodes.length > 0) {
                const firstCode = detectedCodes[0];
                this.scannedCode = firstCode.rawValue;
                this.qrScanError = null;
                this.scanning = false;
                console.log(`QR Code Scanned: ${this.scannedCode}`);
                await this.handleQrCheckInCheckOut();
            }
        },

        handleQrCodeSearchInput() {
            if (this.qrSearchTimeout) {
                clearTimeout(this.qrSearchTimeout);
            }
            this.qrSearchTimeout = setTimeout(() => {
                this.searchGuardianForQrCode(this.qrSearchNationalId);
            }, 500);
        },

        async searchGuardianForQrCode(nationalId) {
            this.qrSearchedGuardian = null;
            this.qrCodeSvgBase64 = null;
            this.showQrCodeDisplay = false;
            this.qrSearchError = null;

            if (!nationalId.trim()) return;

            try {
                const response = await axios.get(`/api/v1/guardians/${nationalId}/children`);
                console.log("API Response:", response.data);
                this.qrSearchedGuardian = response.data.guardian;
                this.qrSearchError = null;
                this.notify('Guardian found! Click "Generate QR Code"');
            } catch (error) {
                console.error("API call failed:", error);
                this.qrSearchedGuardian = null;

                let errorMessage = 'Guardian not found or error fetching data.';
                if (error.response?.data?.message) {
                    errorMessage = error.response.data.message;
                } else if (error.message) {
                    errorMessage = error.message;
                }
                this.qrSearchError = errorMessage;
                this.notify(errorMessage, 'error');
            }
        },
        async generateAllGuardianQrCodes() {
            if (!confirm('This will generate QR codes for ALL guardians. Continue?')) {
                return;
            }

            this.isProcessing = true;
            try {
                const response = await axios.get('/api/v1/guardians/generate-all-qr-codes');
                this.notify(`Successfully generated ${response.data.count} QR codes!`);

                // Optionally download the zip file if your backend returns one
                if (response.data.zip_url) {
                    window.open(response.data.zip_url, '_blank');
                }
            } catch (error) {
                this.notify(error.response?.data?.message || 'Failed to generate QR codes for all guardians.', 'error');
                console.error("Bulk QR Code generation error:", error);
            } finally {
                this.isProcessing = false;
            }
        },


        async generateAndDisplayQrCode() {
            if (!this.qrSearchedGuardian?.id) {
                this.notify("Please search for a guardian first.", 'warning');
                return;
            }

            this.isProcessing = true;
            this.qrCodeSvgBase64 = null;
            this.showQrCodeDisplay = false;

            try {
                const response = await axios.get(`/api/v1/guardians/${this.qrSearchedGuardian.id}/generate-qr`);
                this.qrCodeSvgBase64 = response.data.qr_code_svg_base64;
                this.showQrCodeDisplay = true;
                this.notify('QR Code generated successfully!');
            } catch (error) {
                this.notify(error.response?.data?.message || 'Failed to generate QR Code.', 'error');
                console.error("QR Code generation error:", error);
            } finally {
                this.isProcessing = false;
            }
        },

        clearQrCodeSection() {
            this.qrSearchNationalId = '';
            this.qrSearchedGuardian = null;
            this.qrCodeSvgBase64 = null;
            this.showQrCodeDisplay = false;
            this.qrSearchError = null;
            if (this.qrSearchTimeout) {
                clearTimeout(this.qrSearchTimeout);
            }
        },

        printDisplayedQrCode() {
            if (!this.qrCodeSvgBase64) {
                this.notify("No QR Code to print.", 'warning');
                return;
            }

            const printWindow = window.open('', '_blank');
            if (!printWindow) {
                this.notify("Please allow pop-ups to print the QR code.", 'error');
                return;
            }

            const imageHtml = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Print Guardian QR Code</title>
                <style>
                    body { text-align: center; font-family: sans-serif; }
                    img { max-width: 100%; height: auto; display: block; margin: 20px auto; border: 1px solid #ccc; padding: 10px; }
                    h1, h2 { color: #333; }
                    .guardian-name { margin-bottom: 20px; font-size: 1.5em; }
                    @media print {
                        body { margin: 0; }
                        img { page-break-before: always; }
                    }
                </style>
            </head>
            <body>
                <h1>Guardian QR Code</h1>
                ${this.qrSearchedGuardian ? `<div class="guardian-name">${this.qrSearchedGuardian.full_name} (${this.qrSearchedGuardian.phone})</div>` : ''}
                <img src="data:image/svg+xml;base64,${this.qrCodeSvgBase64}" alt="Guardian QR Code">
                <p>Scan this QR code for quick attendance.</p>
            </body>
            </html>
        `;

            printWindow.document.write(imageHtml);
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
        },

        async onInitError(error) {
            if (error.name === 'NotAllowedError') {
                this.qrScanError = 'Camera access denied! Please allow camera permissions.';
            } else if (error.name === 'NotFoundError') {
                this.qrScanError = 'No camera found on this device.';
            } else if (error.name === 'NotSupportedError') {
                this.qrScanError = 'QR code scanning is not supported by your browser.';
            } else if (error.name === 'InsecureContextError') {
                this.qrScanError = 'Camera access is only allowed in secure contexts (HTTPS or localhost).';
            } else {
                this.qrScanError = `Error initializing camera: ${error.message || error.name}`;
            }
            console.error("QR Scanner Init Error:", error);
            this.scanning = false;
        },

        startQrScan() {
            this.scanning = true;
            this.scannedCode = null;
            this.qrScanError = null;
            this.resetCheckInForm();
            this.resetCheckOutForm();
        },

        stopQrScan() {
            this.scanning = false;
            this.scannedCode = null;
            this.qrScanError = null;
            this.isProcessing = false;
            this.resetCheckInForm();
            this.resetCheckOutForm();
        },

        async handleQrCheckInCheckOut() {
            if (!this.scannedCode) {
                this.notify("No QR code to process.", 'warning');
                this.scanning = false;
                return;
            }

            this.isProcessing = true;
            try {
                const response = await axios.post('/api/v1/attendance/check_qr', {
                    qr_code_data: this.scannedCode
                });

                const {guardian_national_id, children, action_taken, message} = response.data;

                this.resetCheckInForm();
                this.resetCheckOutForm();

                if (action_taken === 'checkin' || action_taken === 'mixed') {
                    this.checkInId = guardian_national_id;
                    this.checkInChildren = children.map(child => ({
                        ...child,
                        is_present: child.current_status === 'present'
                    }));
                    this.showCheckInChildren = true;
                    this.selectedCheckInChildren = children.filter(c => c.current_status === 'available');
                }

                if (action_taken === 'checkout' || action_taken === 'mixed') {
                    this.checkOutId = guardian_national_id;
                    this.checkOutChildren = children.filter(child => child.current_status === 'present')
                        .map(child => ({
                            ...child,
                            is_present: true
                        }));
                    this.showCheckOutChildren = this.checkOutChildren.length > 0;
                    this.selectedCheckOutChildren = children.filter(c => c.current_status === 'present');
                }

                this.notify(message);
            } catch (error) {
                const errorMessage = error.response?.data?.message || 'Error processing QR code.';
                this.notify(errorMessage, 'error');
                console.error("QR Check-in/Out Error:", error);
                this.resetCheckInForm();
                this.resetCheckOutForm();
            } finally {
                this.isProcessing = false;
                this.scannedCode = null;
                this.scanning = false;
            }
        },
        // --- End QR Code Methods ---

        async searchChildrenByGuardianId(nationalId, type) {
            if (!nationalId.trim()) {
                this.hideChildrenDropdown(type);
                return;
            }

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
                        this.notify("Guardian not found", 'error');
                    } else {
                        this.notify("Error fetching children data", 'error');
                    }
                }
            }, 500);
        },

        async handleCheckIn() {
            if (this.selectedCheckInChildren.length === 0) {
                this.notify("Please select at least one child", 'warning');
                return;
            }

            this.isProcessing = true;
            try {
                await axios.post('/api/v1/attendance/checkin', {
                    guardian_national_id: this.checkInId,
                    child_ids: this.selectedCheckInChildren.map(c => c.id)
                });
                this.notify('✅ Checked in successfully!');
                this.totalCheckIns += this.selectedCheckInChildren.length;
                this.resetCheckInForm();
                await this.refreshData();
            } catch (error) {
                this.notify(error.response?.data?.message || 'Check-in failed', 'error');
            } finally {
                this.isProcessing = false;
            }
        },

        async handleCheckOut() {
            if (this.selectedCheckOutChildren.length === 0) {
                this.notify("Please select at least one child", 'warning');
                return;
            }

            this.isProcessing = true;
            try {
                await axios.post('/api/v1/attendance/checkout', {
                    guardian_national_id: this.checkOutId,
                    child_ids: this.selectedCheckOutChildren.map(c => c.id)
                });
                this.notify('✅ Checked out successfully!');
                this.resetCheckOutForm();
                this.refreshData();
            } catch (error) {
                this.notify(error.response?.data?.message || 'Check-out failed', 'error');
            } finally {
                this.isProcessing = false;
            }
        },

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
            // Implementation goes here
        },

        async loadStatistics() {
            // Implementation goes here
        },
        //
        // formatDuration(checkIn, checkOut) {
        //     // Implementation goes here
        // }

        mounted() {
            this.loadStatistics();
            this.startQrScan(); // Automatically start scanning when the component mounts
        },
        beforeUnmount() {
            // Ensure scanner is stopped when component is destroyed
            this.stopQrScan();
        }
    },
}

</script>

<template>
    <div>
        <div class="text-center my-4">
            <img src="/images/ufic.png" alt="SM System Logo" style="max-height: 80px; margin-bottom: 20px;">
            <h2 class="text-primary">UFIC Sunday School Attendance System</h2>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="mdi mdi-qrcode-scan me-2"></i>Scan Guardian QR Code</h5>
            </div>
            <div class="card-body text-center">
                <div v-if="scanning" class="qr-scanner-container mx-auto">
                    <qrcode-stream @detect="onScan" @init="onInitError" />
                    <p class="mt-2 text-muted">Awaiting QR code scan...</p>
                    <p v-if="qrScanError" class="text-danger mt-2">{{ qrScanError }}</p>
                    <button class="btn btn-warning mt-3" @click="stopQrScan" :disabled="isProcessing">
                        <i class="mdi mdi-cancel me-1"></i> Stop Scanning
                    </button>
                </div>
                <div v-else>
                    <p v-if="scannedCode" class="alert alert-success">QR Code Scanned: <strong>{{ scannedCode }}</strong></p>
                    <p v-else class="text-muted">QR scanner is currently inactive. Click 'Start QR Code Scan' to activate.</p>
                    <button class="btn btn-dark" @click="startQrScan" :disabled="isProcessing">
                        <i class="mdi mdi-play me-1"></i> Start QR Code Scan
                    </button>
                </div>
            </div>
        </div>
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

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="mdi mdi-login me-2"></i>Check In (National ID)</h5>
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
                                            <span :class="`badge ${child.current_status === 'present' ? 'bg-warning' : 'bg-success'}`">
                                                {{ child.current_status === 'present' ? 'Present' : 'Available' }}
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
                        <h5 class="mb-0"><i class="mdi mdi-logout me-2"></i>Check Out (National ID)</h5>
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

        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="mdi mdi-rocket-launch me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-center gap-3">
<!--                            <router-link to="/child/open/create" class="btn btn-primary btn-lg">-->
<!--                                <i class="mdi mdi-baby-face-outline me-2"></i> Add New Child-->
<!--                            </router-link>-->
                            <router-link to="/guardian/open/create" class="btn btn-success btn-sm">
                                <i class="mdi mdi-account-plus me-2"></i> Add New Guardian
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="mdi mdi-qrcode me-2"></i>Generate/View Guardian QR Code</h5>
                </div>
                <div class="card-body">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="mdi mdi-account-search"></i></span>
                        <input
                            type="text"
                            v-model="qrSearchNationalId"
                            @input="handleQrCodeSearchInput"
                            class="form-control"
                            placeholder="Search Guardian National ID"
                            :disabled="isProcessing"
                        >
                        <button
                            class="btn btn-outline-secondary"
                            type="button"
                            @click="clearQrCodeSection"
                            :disabled="isProcessing"
                        >
                            <i class="mdi mdi-close"></i> Clear
                        </button>
                    </div>

                    <div v-if="qrSearchError" class="alert alert-danger mt-2">{{ qrSearchError }}</div>

                    <div v-if="qrSearchedGuardian" class="mb-3">
                        <p class="mb-1"><strong>Guardian Found:</strong> {{ qrSearchedGuardian.full_name }}</p>
                        <p class="text-muted small">Phone: {{ qrSearchedGuardian.phone }}</p>
                        <button
                            class="btn btn-primary w-100 mt-2"
                            @click="generateAndDisplayQrCode"
                            :disabled="isProcessing"
                        >
                            <i class="mdi mdi-qrcode-scan me-1"></i>
                            {{ isProcessing ? 'Generating...' : 'Generate QR Code' }}
                        </button>
                    </div>

                    <div v-if="showQrCodeDisplay && qrCodeSvgBase64" class="text-center mt-4 p-3 border rounded bg-light">
                        <h4>QR Code for {{ qrSearchedGuardian ? qrSearchedGuardian.full_name : 'Guardian' }}</h4>
                        <img
                            :src="`data:image/svg+xml;base64,${qrCodeSvgBase64}`"
                            alt="Guardian QR Code"
                            style="width: 250px; height: 250px; border: 1px solid #eee; padding: 10px; background-color: #fff; display: block; margin: 0 auto;"
                        >
                        <button class="btn btn-info mt-3" @click="printDisplayedQrCode">
                            <i class="mdi mdi-printer me-1"></i> Print QR Code
                        </button>
                    </div>

                    <button
                        class="btn btn-primary w-100 mt-6"
                        @click="generateAllGuardianQrCodes"
                        :disabled="isProcessing"
                    >
                        <i class="mdi mdi-qrcode-plus me-1"></i>
                        {{ isProcessing ? 'Processing...' : 'Generate QR Codes for ALL Guardians' }}
                    </button>

                    <p class="text-muted small mt-2">
                        This will generate QR codes for all guardians in the system.
                        May take some time if there are many guardians.
                    </p>
                </div>

            </div>
        </div>

    </div>
</template>

<style scoped>
/* Your existing styles */
.max-height-300 {
    max-height: 300px;
    overflow-y: auto;
}

.child-item {
    transition: all 0.2s;
}
.child-item:hover {
    transform: translateX(3px);
}

.cursor-pointer {
    cursor: pointer;
}

/* --- Styles for QR scanner size and centering --- */
.qr-scanner-container {
    width: 100%;
    max-width: 400px; /* Adjust this value to make the camera smaller/larger */
    height: 300px; /* Adjust this value to control camera height */
    overflow: hidden;
    position: relative;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.qr-scanner-container >>> video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border-radius: 8px;
}
</style>
