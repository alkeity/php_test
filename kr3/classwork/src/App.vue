<template>
  <!-- NOTE: it's an absolutely, completely unfinished disaster, ik. i'm a very slow person, unfortunately, and vue is still confusing to me. -->
    <CustomTable :fields='fields' :values='taskList' :filterOptions='filterOptions'></CustomTable>
</template>

<script setup>
import { ref } from 'vue';
import CustomTable from './components/CustomTable.vue'

const taskList = ref([]);
const fields = ['id', 'userId', 'title', 'completed'];
const filterOptions = [
  { name: "All tasks", value: "all" },
  { name: "Completed", value: "true" },
  { name: "Not completed", value: "false" }
];

async function getTaskList(apiURL) {
    const apiData = await fetch(apiURL);
    const taskData = await apiData.json();
    taskList.value = taskData;
}

getTaskList("https://jsonplaceholder.typicode.com/todos")
</script>

<style scoped>
</style>
