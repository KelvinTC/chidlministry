<template>
    <div class="col-xxl-4 col-lg-6">
        <div class="card rounded-0">

            <!-- Logo -->
            <div class="card-header py-4 text-center border-bottom">
                <a href="/">
                    <span><img src="/images/ufic.png" alt="logo" height="55"></span>
                </a>
            </div>

            <div class="card-body p-4">

                <div class="text-center w-75 m-auto">
                    <h4 class="text-dark-50 text-center pb-0 fw-bold">Change Password</h4>
                    <p class="text-muted mb-3">For security concerns kindly change your password.</p>
                </div>

                <p v-if="message" class="alert text-center mb-4 px-3 bg-primary text-white">
                    {{ message }}
                </p>

                <form @submit.prevent="submit">
                    <div class="form-group mb-3">
                        <label>Old Password</label>
                        <input type="password" v-model="form.old_password" :class="[ 'form-control' , form.errors.get('old_password') ? 'is-invalid' : '' ]" placeholder="Enter Old Password" autocomplete="off">
                        <div v-text="form.errors.get('old_password')" class="invalid-feedback"/>
                    </div>
                    <div class="form-group mb-3">
                        <label>Password</label>
                        <input type="password" v-model="form.password" :class="[ 'form-control' , form.errors.get('password') ? 'is-invalid' : '' ]" placeholder="Enter Password" autocomplete="off">
                        <div v-text="form.errors.get('password')" class="invalid-feedback"/>
                        <div class="help-block text-right"><small> [ Must have at least one digit , capital , small letter and special character] </small></div>
                    </div>
                    <div class="form-group mb-3">
                        <label>Confirm Password</label>
                        <input type="password" v-model="form.password_confirmation" :class="[ 'form-control' , form.errors.get('password_confirmation') ? 'is-invalid' : '' ]" placeholder="Enter Password Confirm" autocomplete="off">
                        <div v-text="form.errors.get('password_confirmation')" class="invalid-feedback"/>
                    </div>
                    <div class="form-group mb-0 text-center">
                        <button @click.prevent="submit" :class="['btn btn-primary px-4' , form.loading || loading ? 'btn-loading' : '']" type="submit">Change Password</button>
                    </div>
                </form>
            </div> <!-- end card-body -->
        </div>
        <!-- end card -->

    </div> <!-- end col -->
</template>

<script>
    import Form from "../../core/form";

    export default {
        name: "ChangePassword",
        data()
        {
            return {
                loading : false,
                message : '',
                form : new Form({
                    old_password : '',
                    password : '',
                    password_confirmation : '',
                })
            };
        },
        methods : {
            submit()
            {
                this.message = "";
                this.form.submit('/password/change').then((response) => {
                    this.form.loading = true;
                    this.loading = true;
                    this.message = response.data.message;
                    setTimeout(() => {
                        window.location = `${window.location.origin}/`;
                    }, 3000 );
                });
            }
        }
    }
</script>

<style scoped>

</style>
