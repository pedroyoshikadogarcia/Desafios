const taskInput = document.getElementById('task-input');
const addTaskBtn = document.getElementById('add-task');
const taskListUL = document.getElementById('task-list'); 

let tasks = JSON.parse(localStorage.getItem('tasks')) || []; 

function loadTasks() {
    tasks.forEach(task => addTaskToDOM(task));
}

function addTask(){
    const taskText = taskInput.value.trim(); 
    if(taskText === "") return;

    tasks.push(taskText); 

    updateLocalStorage()
    
    addTaskToDOM(taskText);

    taskInput.value = "";
}

function addTaskToDOM(task){
    const li = document.createElement('li');
    li.textContent = task;

    const deleteBtn = document.createElement('button');
    deleteBtn.textContent = "Excluir";
    deleteBtn.className = "delete-btn";
    deleteBtn.addEventListener("click", () => removeTask(task, li)); 

    li.appendChild(deleteBtn);
    taskListUL.appendChild(li); 
}

function removeTask(taskText, li){
    tasks = tasks.filter(t => t !== taskText); 
    updateLocalStorage();
    li.remove();
}

function updateLocalStorage(){
    localStorage.setItem('tasks', JSON.stringify(tasks)); 
}

addTaskBtn.addEventListener('click', addTask);

taskInput.addEventListener('keypress', (e) =>{
    if (e.key === "Enter") addTask();
});

loadTasks();