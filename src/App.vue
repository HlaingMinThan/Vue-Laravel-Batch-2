<template>
  	<section class="todoapp">
			<header class="header">
				<h1>todos</h1>
				<input	
					@keyup.enter="addTodo"
					v-model="newTodo"
					class="new-todo"
					placeholder="What needs to be done?"
					autofocus
				/>
			</header>
			<!-- This section should be hidden by default and shown when there are todos -->
			<section class="main">
				<input id="toggle-all" class="toggle-all" type="checkbox" />
				<label for="toggle-all">Mark all as complete</label>
				<ul class="todo-list">
					<!-- These are here just to show the structure of the list items -->
					<!-- List items should get the class `editing` when editing and `completed` when marked as completed -->
					<!-- <li class="completed">
						<div class="view">
							<input class="toggle" type="checkbox" checked />
							<label>Taste JavaScript</label>
							<button class="destroy"></button>
						</div>
						<input class="edit" value="Create a TodoMVC template" />
					</li> -->
					<li 
					:class="[todo.isComplete ? 'completed' : '']" 
					v-for="todo in filteredTodos" :key="todo.id"
					>
						<div class="view">
							<input class="toggle" type="checkbox" 
							v-model="todo.isComplete" />
							<label>{{todo.title}}</label>
							<button class="destroy" @click="destroyTodo(todo.id)"></button>
						</div>
						<input class="edit" value="Rule the web" />
					</li>
				</ul>
			</section>
			<!-- This footer should be hidden by default and shown when there are todos -->
			<footer class="footer">
				<!-- This should be `0 items left` by default -->
				<span class="todo-count"><strong>{{ leftCount }}</strong> item left</span>
				<!-- Remove this if you don't implement routing -->
				<ul class="filters">
					<li>
						<a :class="[filterType === 'all' ? 'selected' : '']" href="#/" @click="filterType = 'all'">All</a>
					</li>
					<li>
						<a :class="[filterType === 'incomplete' ? 'selected' : '']"  href="#/" @click="filterType = 'incomplete'">Active</a>
					</li>
					<li>
						<a :class="[filterType === 'incomplete' ? 'completed' : '']"  href="#/" @click="filterType = 'completed'">Completed</a>
					</li>
				</ul>
				<!-- Hidden if no completed items are left ↓ -->
				<button @click="clearCompleted" class="clear-completed">Clear completed</button>
			</footer>
	</section>
	<footer class="info">
		<p>Double-click to edit a todo</p>
		<!-- Remove the below line ↓ -->
		<p>Template by <a href="http://sindresorhus.com">Sindre Sorhus</a></p>
		<!-- Change this out with your name and url ↓ -->
		<p>Created by <a href="http://todomvc.com">you</a></p>
		<p>Part of <a href="http://todomvc.com">TodoMVC</a></p>
	</footer>
</template>

<script>
export default {
	data(){
		return {
			todos: [
				{id : 1,title:"First Todo",isComplete:true},
				{id : 2,title:"Second Todo",isComplete:true},
				{id : 3,title:"Third Todo",isComplete:false},
			],
			newTodo:"", //"hello world",
			filterType :"all",
		}
	},
	// watch : {
	// 	filterType(){
	// 		alert(this.filterType);
	// 	}
	// },
	computed : {
		leftCount(){
			let inCompleteTodos = this.todos.filter(todo => !todo.isComplete);
			return inCompleteTodos.length;
		},
		filteredTodos(){
			//filter type === 'all'
			if(this.filterType === 'all') {
				return this.todos;
			}
			if(this.filterType === 'incomplete') {
				return this.todos.filter(todo => !todo.isComplete)
			}
			if(this.filterType === 'completed') {
				return this.todos.filter(todo => todo.isComplete)
			}
		}
	},
	methods: {
		addTodo(){
			this.todos.unshift(
				{
					id : this.todos.length + 1,
					title: this.newTodo,
					isComplete:false
				},
			)
			this.newTodo = ""
		},
		destroyTodo(id) {
			this.todos = this.todos.filter(todo => todo.id !=id);
		},
		clearCompleted(){
			this.todos = this.todos.filter(todo => !todo.isComplete);
		}
	}
}
</script>

<style>

</style>