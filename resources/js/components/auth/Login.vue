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
                    <p class="text-muted mb-3">Enter your email address and password to login.</p>
                </div>

                <p v-if="message" class="alert text-center mb-4 px-3 bg-primary text-white">
                    {{ message }}
                </p>

                <form @submit.prevent="submit">
                    <div class="form-group mb-3">
                        <label>Email address</label>
                        <input type="text" v-model="form.email" :class="[ 'form-control' , form.errors.get('email') ? 'is-invalid' : '' ]" placeholder="Enter your email" autocomplete="unique-1">
                        <div v-text="form.errors.get('email')" class="invalid-feedback"></div>
                    </div>
                    <div class="form-group mb-3">
                        <div class="d-flex">
                            <label class="me-auto">Password</label>
                            <a v-if="!otpSent" href="/password/reset">Forgot your password?</a>
                        </div>
                        <input type="password" v-model="form.password" :class="[ 'form-control' , form.errors.get('password') ? 'is-invalid' : '' ]"  placeholder="Enter your password" autocomplete="unique-2">
                        <div v-text="form.errors.get('password')" class="invalid-feedback"></div>
                    </div>
                    <div v-if="otpSent" class="form-group mb-3">
                        <label>OTP</label>
                        <input type="number" v-model="form.otp" :class="[ 'form-control' , form.errors.get('otp') ? 'is-invalid' : '' ]" placeholder="Enter OTP" autocomplete="unique-3">
                        <div v-text="form.errors.get('otp')" class="invalid-feedback"></div>
                    </div>
                    <div v-if="!otpSent" class="form-group mb-0 text-center">
                        <button @click.prevent="otp" :class="['btn btn-primary px-4' , form.loading || loading ? 'btn-loading' : '']" type="submit">Login</button>
                    </div>
                    <div v-if="otpSent" class="form-group mb-0 text-center">
                        <button @click.prevent="authenticate" :class="['btn btn-primary px-4' , form.loading  || loading ? 'btn-loading' : '']" type="submit">Login</button>
                        <div class="mt-2">
                            <a @click.prevent="otp" href="#" class="text-primary"><small> Get new OTP ?</small></a>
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
        name: "Login",
        data(){
            return {

                loading : false,
                otpSent : false,
                message : '',

                form : new Form({
                    email : '',
                    password  :'',
                    otp : ''
                })
            };
        },

        methods : {

            submit()
            {
                if (this.otpSent)
                {
                    this.authenticate();
                    return;
                }

                this.otp();
            },

            otp()
            {
                this.message = "";

                this.form.submit('/otp').then((response) => {
                    this.message = response.data.message;
                    if (response.data.body.login)
                    {
                        this.proceed();
                        return;
                    }

                    this.otpSent = true;

                });
            },

            authenticate()
            {
                this.message = "";
                this.form.submit('/login').then((response) => {
                    this.message = response.data.message;
                    this.proceed();
                });
            },

            proceed()
            {
                this.loading = true;
                let location = this.$route.fullPath;
                setTimeout(() => {
                    window.location = `${window.location.origin}/#${location}`;
                }, 2000 );
            }
        }
    }
</script>

<style scoped>

</style>
