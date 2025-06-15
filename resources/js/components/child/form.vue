<script>
import Form from "../../core/form";
import DataSelect from "../core/DataSelect.vue";
import MultiDataSelect from "../core/MultiDataSelect.vue";
import DefaultSelect from "../core/select.vue"

export default {
    name: "child-form",
    components: {DefaultSelect, MultiDataSelect, DataSelect  },
    props: ['edit', 'id'],
    data() {
        return {
            user : window.user,
            system : {
            },
            form: new Form({
                test : '',
                first_name: '',
                last_name: '',
                date_of_birth: '',
                // class_id: '',
                // status: '',
                password: '',
                roles: [],

            }, {
                roles : [],
            }),
        };
    },
    mounted() {
        if (this.edit)
        {
            this.init();
        }
    },
    methods: {
        init() {
            this.form.loading = true;
            window.axios.get(`/child/${this.id}/view`).then((response) => {
                this.form.extract(response.data.body.model);
                this.form.store('roles' ,response.data.body.model);
                this.form.loading = false;
            });
        },
        create() {
            this.form.submit(this.edit ? `/child/${this.id}/update` : '/child/create').then((response) => {
                window.alerts.success(response).then((response) => {
                    if (!this.edit)
                    {
                        console.log(response.data.body);
                        this.$router.push(`/child/${response.data.body.model.id}/view`);
                    }
                });
            }).catch((error) => {
            }).finally(() => {
            });
        }
    }
}
</script>
<template>

    <form @submit.prevent="create" class="row">
        <div class="col-lg-12">
            <div :class="['dimmer' , form.loading ? 'active' : '']">
                <div class="loader"></div>
                <div class="dimmer-content">
                    <div class="">
                        <div class="card-body">
                            <h4 class="mb-3"> {{ this.edit ? 'Edit' : 'Create' }}Child</h4>
                            <div class="form-horizontal">
                                <div class="form-group row mb-3 align-items-center">
                                    <label class="col-lg-3 col-form-label"> First Name</label>
                                    <div class="col-lg-9">
                                        <input type="text" name="first_name" v-model="form.first_name"
                                               :class="[ 'form-control mw-400' , form.errors.get('first_name') ? 'is-invalid' : '' ]"
                                               placeholder="Name">
                                        <div v-text="form.errors.get('first_name')" class="invalid-feedback"/>
                                    </div>
                                </div>
                                <div class="form-group row mb-3 align-items-center">
                                    <label class="col-lg-3 col-form-label">Last Name</label>
                                    <div class="col-lg-9">
                                        <input type="text" name="last_name" v-model="form.last_name"
                                               :class="[ 'form-control mw-400' , form.errors.get('last_name') ? 'is-invalid' : '' ]"
                                               placeholder="Last Name">
                                        <div v-text="form.errors.get('last_name')" class="invalid-feedback"/>
                                    </div>
                                </div>
                                <div class="form-group row mb-3 align-items-center">
                                    <label class="col-lg-3 col-form-label">Date of Birth</label>
                                    <div class="col-lg-9">
                                        <input type="text" name="date_of_birth" v-model="form.date_of_birth"
                                               :class="[ 'form-control mw-400' , form.errors.get('date_of_birth') ? 'is-invalid' : '' ]"
                                               placeholder="Date of Birth">
                                        <div v-text="form.errors.get('date_of_birth')" class="invalid-feedback"/>
                                    </div>
                                </div>
<!--                                <div class="form-group row mb-3 align-items-center">-->
<!--                                    <label class="col-lg-3 col-form-label">Class</label>-->
<!--                                    <div class="col-lg-9">-->
<!--                                        <select name="class_id" v-model="form.class_id"-->
<!--                                                :class="[ 'form-control mw-400' , form.errors.get('class_id') ? 'is-invalid' : '' ]">-->
<!--                                        </select>-->
<!--                                        <div v-text="form.errors.get('class_id')" class="invalid-feedback"/>-->
<!--                                    </div>-->
<!--                                </div>-->

<!--                                <div class="form-group row mb-3 align-items-center">-->
<!--                                    <label class="col-lg-3 col-form-label">Status</label>-->
<!--                                    <div class="col-lg-9">-->
<!--                                        <input type="text" name="status" v-model="form.status"-->
<!--                                               :class="[ 'form-control mw-400' , form.errors.get('status') ? 'is-invalid' : '' ]"-->
<!--                                               placeholder="Status">-->
<!--                                        <div v-text="form.errors.get('status')" class="invalid-feedback"/>-->
<!--                                    </div>-->
<!--                                </div>-->

                                <div class="form-group mb-0 justify-content-end row">
                                    <div class="col-lg-9">
                                        <button type="submit" @click.prevent="create"
                                                :class="['btn btn-primary' , form.loading ? 'btn-loading' : '']">{{
                                                this.edit ? 'Edit' : 'Create' }} User
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

</template>
