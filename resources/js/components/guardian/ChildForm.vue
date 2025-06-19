<template>
    <div class="border p-3 mb-3 rounded">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-2">
                    <label>First Name *</label>
                    <input
                        v-model="child.first_name"
                        class="form-control"
                        placeholder="Child First Name"
                        required
                    />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-2">
                    <label>Last Name *</label>
                    <input
                        v-model="child.last_name"
                        class="form-control"
                        placeholder="Child Last Name"
                        required
                    />
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-2">
                    <label>Date of Birth *</label>
                    <input
                        v-model="child.date_of_birth"
                        type="date"
                        class="form-control"
                        required
                    />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-2">
                    <label>Class *</label>
                    <select v-model="child.class_id" class="form-control" required>
                        <option value="">Select Class</option>
                        <option v-for="cls in classes" :value="cls.id">
                            {{ cls.name }}
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-sm btn-danger" @click="$emit('remove', index)">
            <i class="fas fa-trash"></i> Remove Child
        </button>
    </div>
</template>

<script>
export default {
    name: "ChildForm",
    props: {
        child: {
            type: Object,
            required: true
        },
        index: {
            type: Number,
            required: true
        },
        classes: {
            type: Array,
            default: () => []
        }
    }
}
</script>
