<script>
import FormPage from "./form.vue";
export default {
    components: {FormPage}
}
</script>
<template>
    <form-page :id="$route.params.id" :edit="true"/>
</template>
