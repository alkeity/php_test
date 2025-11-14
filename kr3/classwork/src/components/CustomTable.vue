<template>

<div>
    <select v-on:change="filterRows">
        <option v-for="option in filterOptions" value="{{ option.value }}">{{ option.name }}</option>
    </select>

    <table id="taskTable">
        <thead>
            <tr>
                <th v-for="field in fields" :key="field">
                    {{ field }}
                </th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="item in values" :key="item">
                <td v-for="field in fields" :key="field">
                    {{ item[field] }}
                </td>
            </tr>
        </tbody>
    </table>
</div>

</template>

<script>
export default {
    name: 'CustomTable',
    data: function() {
        return {
            tableData: {...this.values}
        }
    },
    props: {
        fields: {
            type: Array,
            default: []
        },
        values: {
            type: Array,
            default: []
        },
        filterOptions: {
            type: Array,
            default: []
        }
    },
    methods: {
        filterRows: function(event) {
            let value = event.target.value;
            if (value = 'all') {
                this.values = value
            }
        }
    }
}
</script>

<style scoped>
</style>
