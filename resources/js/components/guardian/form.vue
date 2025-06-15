<template>
    <form @submit.prevent="submitForm" class="row">
        <div class="col-lg-12">
            <div :class="['dimmer', form.loading ? 'active' : '']">
                <div class="loader"></div>
                <div class="dimmer-content">
                    <div class="card-body">
                        <h4 class="mb-3">{{ edit ? 'Edit' : 'Create' }} Guardian</h4>

                        <!-- Guardian Details -->
                        <div class="form-group row mb-3">
                            <label class="col-lg-3 col-form-label">First Name</label>
                            <div class="col-lg-9">
                                <input v-model="form.first_name" class="form-control mw-400" placeholder="First Name" />
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-lg-3 col-form-label">Last Name</label>
                            <div class="col-lg-9">
                                <input v-model="form.last_name" class="form-control mw-400" placeholder="Last Name" />
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-lg-3 col-form-label">National ID</label>
                            <div class="col-lg-9">
                                <input v-model="form.national_id" class="form-control mw-400" placeholder="National ID" />
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-lg-3 col-form-label">Phone</label>
                            <div class="col-lg-9">
                                <input v-model="form.phone" class="form-control mw-400" placeholder="Phone" />
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-lg-3 col-form-label">Address</label>
                            <div class="col-lg-9">
                                <input v-model="form.address" class="form-control mw-400" placeholder="Address" />
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-lg-3 col-form-label">Relationship</label>
                            <div class="col-lg-9">
                                <input v-model="form.relationship" class="form-control mw-400" placeholder="Relationship" />
                            </div>
                        </div>

                        <!-- Children -->
                        <hr />
                        <h5>Add Children</h5>
                        <div v-for="(child, index) in form.children" :key="index" class="border p-3 mb-3 rounded">
                            <div class="form-group mb-2">
                                <input v-model="child.first_name" class="form-control" placeholder="Child First Name" />
                            </div>
                            <div class="form-group mb-2">
                                <input v-model="child.last_name" class="form-control" placeholder="Child Last Name" />
                            </div>
                            <div class="form-group mb-2">
                                <input v-model="child.date_of_birth"
                                       type="date"
                                       class="form-control"
                                       placeholder="Date of Birth" />
                            </div>
                            <div class="form-group mb-2">
                                <input v-model="child.date_of_birth" class="form-control" placeholder="Date of Birth" />
                            </div>
                            <div class="form-group mb-2">
                                <input v-model="child.class_id" class="form-control" placeholder="Class ID" />
                            </div>
<!--                            <div class="form-group mb-2">-->
<!--                                <input v-model="child.status" class="form-control" placeholder="Status" />-->
<!--                            </div>-->
<!--                            <div class="form-group mb-2">-->
<!--                                <input v-model="child.relationship" class="form-control" placeholder="Relationship (e.g. Father)" />-->
<!--                            </div>-->
<!--                            <div class="form-check mb-2">-->
<!--                                <input type="checkbox" v-model="child.is_authorized" class="form-check-input" />-->
<!--                                <label class="form-check-label">Is Authorized?</label>-->
<!--                            </div>-->
                            <button type="button" class="btn btn-sm btn-danger" @click="removeChild(index)">Remove Child</button>
                        </div>
                        <button type="button" class="btn btn-secondary mb-4" @click="addChild">Add Another Child</button>

                        <!-- Submit -->
                        <div class="form-group row">
                            <div class="col-lg-9 offset-lg-3">
                                <button :class="['btn btn-primary', form.loading ? 'btn-loading' : '']" type="submit">
                                    {{ edit ? 'Update' : 'Create' }} Guardian
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
</template>

<script>
import Form from "../../core/form";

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
            window.axios.get(`/guardian/${this.id}/view`).then((response) => {
                this.form.extract(response.data.body.guardian);
                this.form.children = response.data.body.guardian.children.map(child => ({
                    ...child,
                    relationship: child.pivot.relationship,
                    is_authorized: child.pivot.is_authorized,
                }));
            }).finally(() => {
                this.form.loading = false;
            });
        },
        addChild() {
            this.form.children.push({
                first_name: '',
                last_name: '',
                date_of_birth: '',
                class_id: '',
                // status: '',
                // is_authorized: true,
            });
        },
        removeChild(index) {
            this.form.children.splice(index, 1);
        },
        submitForm() {
            const url = this.edit ? `/guardian/${this.id}/update` : '/guardian/create';
            this.form.submit(url)
                .then((response) => {
                    window.alerts.success(response).then(() => {
                        if (!this.edit) {
                            this.$router.push(`/guardian/${response.data.body.guardian.id}/view`);
                        }
                    });
                })
                .catch((error) => {
                    console.error(error);
                });
        }
    }
};
</script>
