const display = document.getElementById('display');
const buttons = document.querySelectorAll('.btn'); 
const clear = document.getElementById('clear');
const equals = document.getElementById('equals');

let currentInput = "";

function updateDisplay(){
    display.value = currentInput;
}


buttons.forEach(button => {
    
    button.addEventListener('click', () =>{ 
        const value= button.getAttribute('data-value');

        
        if(value && button.id !== "equals" && button.id !== 'clear'){ 
            currentInput += value;
            
            updateDisplay(); 
        }
    })
});


clear.addEventListener('click', () =>{
    currentInput = "";
    updateDisplay()
});

equals.addEventListener('click', () =>{
    try{
        currentInput = eval(currentInput).toString();
        updateDisplay();
    }catch(error){
        display.value="Erro";
        currentInput="";
    }
})