<template>
    <li @click="completeTodo(todo.id)" class="p-4" :class="[todo.completed ? 'bg-green-500':'bg-red-500']">
    {{ todo.title }}
    </li>
</template>

<script>
export default {
    props:['todo'],
    methods : {
        completeTodo(todoId) {
            this.$emit('completeTodo',todoId);
        }
    }
}
</script>

<style>

</style>