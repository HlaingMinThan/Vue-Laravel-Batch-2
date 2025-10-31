<template>
    <h1 class="text-xl font-bold">Book names</h1>
    <ul>
      <li v-for="book in books" :key="book.id">
        {{book.title}}
      </li>
    </ul>
</template>

<script>
export default {
  data(){
    return {
      books : [
        {id :1,title:"JS Basics"},
        {id :2,title:"JS Basics"}
      ]
    }
  }
}
</script>

<style>

</style>