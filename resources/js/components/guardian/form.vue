<template>
    <form @submit.prevent="submitForm" class="row">
        <div class="col-lg-12">
            <div :class="['dimmer', form.loading ? 'active' : '']">
                <div class="loader"></div>
                <div class="dimmer-content">
                    <div class="card-body">
                        <h4 class="mb-3">{{ edit ? 'Edit' : 'Create' }} Guardian</h4>

                        <!-- Guardian Details -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="first_name">First Name *</label>
                                    <input
                                        id="first_name"
                                        v-model="form.first_name"
                                        class="form-control"
                                        placeholder="First Name"
                                        required
                                    />
                                    <small class="text-danger" v-if="form.errors.first_name">{{ form.errors.first_name }}</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="last_name">Last Name *</label>
                                    <input
                                        id="last_name"
                                        v-model="form.last_name"
                                        class="form-control"
                                        placeholder="Last Name"
                                        required
                                    />
                                    <small class="text-danger" v-if="form.errors.last_name">{{ form.errors.last_name }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="national_id">National ID *</label>
                                    <input
                                        id="national_id"
                                        v-model="form.national_id"
                                        class="form-control"
                                        placeholder="National ID"
                                        pattern="[0-9]{2}-[0-9]{7}[A-Z]{1}[0-9]{2}"
                                        title=""
                                        required
                                        @input="validateNationalId"
                                    />
                                    <small class="text-danger" v-if="form.errors.national_id">{{ form.errors.national_id }}</small>
<!--                                    <small class="text-muted">Format: 63-4567564Y56 (2 digits, hyphen, 7 digits, 1 letter, 2 digits)</small>-->
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="phone">Phone *</label>
                                    <input
                                        id="phone"
                                        v-model="form.phone"
                                        class="form-control"
                                        placeholder="Phone"
                                        required
                                        pattern="[0-9]{10,15}"
                                    />
                                    <small class="text-danger" v-if="form.errors.phone">{{ form.errors.phone }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="address">Address</label>
                            <input
                                id="address"
                                v-model="form.address"
                                class="form-control"
                                placeholder="Address"
                            />
                            <small class="text-danger" v-if="form.errors.address">{{ form.errors.address }}</small>
                        </div>

                        <div class="form-group mb-3">
                            <label for="relationship">Relationship *</label>
                            <select
                                id="relationship"
                                v-model="form.relationship"
                                class="form-control"
                                required
                            >
                                <option value="">Select Relationship</option>
                                <option value="Parent">Parent</option>
                                <option value="Guardian">Guardian</option>
                                <option value="Relative">Relative</option>
                                <option value="Other">Other</option>
                            </select>
                            <small class="text-danger" v-if="form.errors.relationship">{{ form.errors.relationship }}</small>
                        </div>

                        <!-- Children -->
                        <hr />
                        <h5>Children</h5>
                        <child-form
                            v-for="(child, index) in form.children"
                            :key="index"
                            :child="child"
                            :index="index"
                            @remove="removeChild"
                            :classes="classes"
                        />

                        <button type="button" class="btn btn-secondary mb-4" @click="addChild">
                            <i class="fas fa-plus"></i> Add Child
                        </button>

                        <!-- Submit -->
                        <div class="form-group">
                            <button
                                :class="['btn btn-primary', form.loading ? 'btn-loading' : '']"
                                type="submit"
                                :disabled="form.loading"
                            >
                                <span v-if="form.loading" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                {{ edit ? 'Update' : 'Create' }} Guardian
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</template>

<script>
import Form from "../../core/form";
import Swal from 'sweetalert2';
import ChildForm from './ChildForm.vue';

export default {
    name: "guardian-form",
    components: { ChildForm },
    props: ['edit', 'id'],
    data() {
        return {
            form: new Form({
                first_name: '',
                last_name: '',
                national_id: '',
                phone: '',
                address: '',
                relationship: '',
                children: [],
            }),
            classes: [] // Would be populated from API
        };
    },
    async mounted() {
        // Load classes from API
        await this.fetchClasses();

        if (this.edit) {
            this.loadGuardian();
        }
    },
    methods: {

        formatNationalId(event) {
            let value = event.target.value.replace(/[^0-9A-Za-z]/g, '');

            // Auto-insert hyphen after 2 digits
            if (value.length > 2) {
                value = value.substring(0, 2) + '-' + value.substring(2);
            }

            // Ensure uppercase for the letter
            if (value.length > 10) {
                value = value.substring(0, 10) + value[10].toUpperCase() + value.substring(11);
            }

            // Limit to 13 characters (2 + hyphen + 7 + 1 + 2)
            value = value.substring(0, 13);

            // Update the v-model
            this.form.national_id = value;

            // Validate the format
            this.validateNationalId();
        },

        validateNationalId() {
            const nationalIdRegex = /^[0-9]{2}-[0-9]{7}[A-Z]{1}[0-9]{2}$/;
            if (this.form.national_id && !nationalIdRegex.test(this.form.national_id)) {
                this.form.errors.national_id = 'Please enter a valid National ID in the format 63-4567564Y56';
            } else {
                this.form.errors.national_id = '';
            }
        },
        // async fetchClasses() {
        //     try {
        //         const response = await window.axios.get('/classes');
        //         this.classes = response.data;
        //     } catch (error) {
        //         console.error('Failed to fetch classes', error);
        //     }
        // },

        async fetchClasses() {
            // Instead of API call, we'll use the predefined classes
            this.classes = [
                { id: 'ECD', name: 'ECD' },
                { id: 'Grade 1', name: 'Grade 1' },
                { id: 'Grade 2', name: 'Grade 2' },
                { id: 'Grade 3', name: 'Grade 3' },
                { id: 'Grade 4', name: 'Grade 4' },
                { id: 'Grade 5', name: 'Grade 5' },
                { id: 'Grade 6', name: 'Grade 6' },
                { id: 'Grade 7', name: 'Grade 7' },
                { id: 'Form 1', name: 'Form 1' },
                { id: 'Form 2', name: 'Form 2' }
            ];
        },
        loadGuardian() {
            this.form.loading = true;
            window.axios.get(`/guardian/${this.id}/view`)
                .then((response) => {
                    this.form.extract(response.data.body.guardian);
                    this.form.children = response.data.body.guardian.children.map(child => ({
                        ...child,
                        relationship: child.pivot.relationship,
                        is_authorized: child.pivot.is_authorized,
                    }));
                })
                .catch(error => {
                    this.showError(error.response?.data?.message || 'Failed to load guardian data');
                })
                .finally(() => {
                    this.form.loading = false;
                });
        },
        addChild() {
            this.form.children.push({
                first_name: '',
                last_name: '',
                date_of_birth: '',
                class_id: '',
            });
        },
        removeChild(index) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This will remove the child from the form',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, remove it'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.form.children.splice(index, 1);
                }
            });
        },
        async submitForm() {
            const url = this.edit ? `/guardian/${this.id}/update` : '/guardian/create';

            try {
                const response = await this.form.submit(url);

                Swal.fire({
                    title: 'Success!',
                    text: response.data.message || 'Operation completed successfully',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    // Always redirect to view after success, whether creating or editing
                    this.$router.push(`/guardian/${response.data.body.guardian.id}/view`);
                });
            } catch (error) {
                let errorMessage = 'An error occurred';

                if (error.response) {
                    if (error.response.status === 422) {
                        this.form.errors = error.response.data.errors;
                        errorMessage = 'Please correct the errors in the form';
                    } else {
                        errorMessage = error.response.data.message || errorMessage;
                    }
                }

                this.showError(errorMessage);
            }
        },
        showError(message) {
            Swal.fire({
                title: 'Error!',
                text: message,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    }
};
</script>

<style scoped>
.mw-400 {
    max-width: 400px;
}
.form-group {
    margin-bottom: 1rem;
}
.dimmer {
    position: relative;
}
.dimmer.active {
    opacity: 0.7;
    pointer-events: none;
}
.dimmer.active .loader {
    display: block;
}
.loader {
    display: none;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

select.form-control {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 1em;
}
</style>
