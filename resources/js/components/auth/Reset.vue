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
                    <h4 class="text-dark-50 text-center pb-0 fw-bold">Sign In</h4>
                    <p class="text-muted mb-3">Enter your email address and token to reset password.</p>
                </div>

                <p v-if="message" class="alert text-center mb-4 px-3 bg-primary text-white">
                    {{ message }}
                </p>

                <form @submit.prevent="submit">
                    <div class="form-group mb-3">
                        <label>Email address</label>
                        <input type="text" v-model="form.email" :class="[ 'form-control' , form.errors.get('email') ? 'is-invalid' : '' ]" placeholder="Enter your email" autocomplete="off">
                        <div v-text="form.errors.get('email')" class="invalid-feedback"/>
                    </div>
                    <div v-if="otpSent" class="form-group mb-3">
                        <label>Token</label>
                        <input type="text" v-model="form.token" :class="[ 'form-control' , form.errors.get('token') ? 'is-invalid' : '' ]" placeholder="Enter Token" autocomplete="off">
                        <div v-text="form.errors.get('token')" class="invalid-feedback"/>
                    </div>
                    <div v-if="otpSent" class="form-group mb-3">
                        <label>Password</label>
                        <input type="password" v-model="form.password" :class="[ 'form-control' , form.errors.get('password') ? 'is-invalid' : '' ]" placeholder="Enter Password" autocomplete="off">
                        <div v-text="form.errors.get('password')" class="invalid-feedback"/>
                        <div class="help-block text-right"><small> [ Must have at least one digit , capital , small letter and special character] </small></div>
                    </div>
                    <div v-if="otpSent" class="form-group mb-3">
                        <label>Confirm Password</label>
                        <input type="password" v-model="form.password_confirmation" :class="[ 'form-control' , form.errors.get('password_confirmation') ? 'is-invalid' : '' ]" placeholder="Enter Password Confirm" autocomplete="off">
                        <div v-text="form.errors.get('password_confirmation')" class="invalid-feedback"/>
                    </div>
                    <div v-if="!otpSent" class="form-group mb-0 text-center">
                        <button @click.prevent="otp" :class="['btn btn-primary px-4' , form.loading || loading ? 'btn-loading' : '']" type="submit"> Get Reset Token</button>
                    </div>
                    <div v-if="otpSent" class="form-group mb-0 text-center">
                        <button @click.prevent="verify" :class="['btn btn-primary px-4' , form.loading || loading  ? 'btn-loading' : '']" type="submit">Reset Password</button>
                        <div class="mt-2">
                            <a @click.prevent="otp" href="#" class="text-primary"><small> Get new Reset Token ?</small></a>
                        </div>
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
        name: "Reset",
        data()
        {
            return {
                loading : false,
                otpSent : false,
                message : '',
                form : new Form({
                    email : '',
                    password  :'',
                    password_confirmation  :'',
                    token : ''
                })
            };
        },
        methods : {

            submit()
            {
                if (this.otpSent)
                {
                    this.verify();
                    return;
                }

                this.otp();
            },

            otp()
            {
                this.message = "";
                this.form.submit('/password/reset').then((response) => {
                    this.otpSent = true;
                    this.message = response.data.message;
                });
            },
            verify()
            {
                this.message = "";
                this.form.submit('/reset').then((response) => {
                    this.message = response.data.message;
                    this.loading = true;
                    setTimeout(() => {
                        window.location = `${window.location.origin}/login`;
                    }, 2000 );

                });
            }
        }
    }
</script>

<style scoped>

</style>
