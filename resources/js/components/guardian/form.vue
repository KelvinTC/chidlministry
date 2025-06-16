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
                                    <label>First Name</label>
                                    <input v-model="form.first_name" class="form-control" placeholder="First Name" />
                                    <small class="text-danger" v-if="form.errors.first_name">{{ form.errors.first_name }}</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Last Name</label>
                                    <input v-model="form.last_name" class="form-control" placeholder="Last Name" />
                                    <small class="text-danger" v-if="form.errors.last_name">{{ form.errors.last_name }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>National ID</label>
                                    <input v-model="form.national_id" class="form-control" placeholder="National ID" />
                                    <small class="text-danger" v-if="form.errors.national_id">{{ form.errors.national_id }}</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Phone</label>
                                    <input v-model="form.phone" class="form-control" placeholder="Phone" />
                                    <small class="text-danger" v-if="form.errors.phone">{{ form.errors.phone }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label>Address</label>
                            <input v-model="form.address" class="form-control" placeholder="Address" />
                            <small class="text-danger" v-if="form.errors.address">{{ form.errors.address }}</small>
                        </div>

                        <div class="form-group mb-3">
                            <label>Relationship</label>
                            <input v-model="form.relationship" class="form-control" placeholder="Relationship" />
                            <small class="text-danger" v-if="form.errors.relationship">{{ form.errors.relationship }}</small>
                        </div>

                        <!-- Children -->
                        <hr />
                        <h5>Children</h5>
                        <div v-for="(child, index) in form.children" :key="index" class="border p-3 mb-3 rounded">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label>First Name</label>
                                        <input v-model="child.first_name" class="form-control" placeholder="Child First Name" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label>Last Name</label>
                                        <input v-model="child.last_name" class="form-control" placeholder="Child Last Name" />
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label>Date of Birth</label>
                                        <input v-model="child.date_of_birth" type="date" class="form-control" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label>Class</label>
                                        <select v-model="child.class_id" class="form-control">
                                            <option value="">Select Class</option>
                                            <option value="ECD">ECD</option>
                                            <option v-for="grade in 7" :value="'Grade ' + grade">Grade {{ grade }}</option>
                                            <option v-for="form in 4" :value="'Form ' + form">Form {{ form }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-sm btn-danger" @click="removeChild(index)">
                                Remove Child
                            </button>
                        </div>

                        <button type="button" class="btn btn-secondary mb-4" @click="addChild">
                            Add Child
                        </button>

                        <!-- Submit -->
                        <div class="form-group">
                            <button :class="['btn btn-primary', form.loading ? 'btn-loading' : '']" type="submit">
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

export default {
    name: "guardian-form",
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
        };
    },
    mounted() {
        if (this.edit) {
            this.loadGuardian();
        }
    },
    methods: {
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
            this.form.children.splice(index, 1);
        },
        submitForm() {
            const url = this.edit ? `/guardian/${this.id}/update` : '/guardian/create';

            this.form.submit(url)
                .then((response) => {
                    Swal.fire({
                        title: 'Success!',
                        text: response.data.message || 'Operation completed successfully',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        if (!this.edit) {
                            this.$router.push(`/guardian/${response.data.body.guardian.id}/view`);
                        }
                    });
                })
                .catch((error) => {
                    let errorMessage = 'An error occurred';

                    if (error.response) {
                        // Handle validation errors
                        if (error.response.status === 422) {
                            this.form.errors = error.response.data.errors;
                            errorMessage = 'Please correct the errors in the form';
                        } else {
                            errorMessage = error.response.data.message || errorMessage;
                        }
                    }

                    this.showError(errorMessage);
                });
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
</style>
