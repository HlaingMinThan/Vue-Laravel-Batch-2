<template>
  <div class="flex h-screen justify-center items-center">
    <div class="text-center">
      <h1 class="font-bold text-xl my-2">Todo list</h1>
      <ul class="space-y-4">
        <TodoItem
          @completeTodo="completeTodo" 
          v-for="todo in todos" 
          :key="todo.id" 
          :todo="todo"
        />
      </ul>
    </div>
  </div>
</template>

<script>
import TodoItem from './components/TodoItem.vue'
export default {
  components: { TodoItem },
  data(){
    return {
      todos : [
        {id:1,title:"First todo",completed:false},
        {id:2,title:"Second todo",completed:true},
        {id:3,title:"Third todo",completed:false},
      ]
    }
  },
  methods:{
    completeTodo(todoId){
        this.todos = this.todos.map(todo => {
          if(todo.id === todoId) {
            return  {
              ...todo,
              completed:!todo.completed
            }
          }
          return todo;
        })
    }
  }
}
</script>

<style>

</style>