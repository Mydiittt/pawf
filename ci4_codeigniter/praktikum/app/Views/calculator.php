<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Calculator Sederhana</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#1e1e1e;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.calculator{
    background:#2c2c2c;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 15px rgba(0,0,0,0.5);
}

#display{
    width:100%;
    height:50px;
    font-size:20px;
    margin-bottom:10px;
    text-align:right;
    padding:10px;
    border:none;
    border-radius:5px;
}

.buttons{
    display:grid;
    grid-template-columns:repeat(4,60px);
    gap:10px;
}

button{
    height:50px;
    font-size:18px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    background:#444;
    color:white;
}

button:hover{
    background:#666;
}

.equal{
    background:#ff9500;
}

.equal:hover{
    background:#ffa733;
}

.clear{
    background:#d9534f;
}

.clear:hover{
    background:#e46b67;
}
</style>
</head>

<body>

<div class="calculator">
    <input type="text" id="display" disabled>

    <div class="buttons">
        <button onclick="add('7')">7</button>
        <button onclick="add('8')">8</button>
        <button onclick="add('9')">9</button>
        <button onclick="add('/')">/</button>

        <button onclick="add('4')">4</button>
        <button onclick="add('5')">5</button>
        <button onclick="add('6')">6</button>
        <button onclick="add('*')">*</button>

        <button onclick="add('1')">1</button>
        <button onclick="add('2')">2</button>
        <button onclick="add('3')">3</button>
        <button onclick="add('-')">-</button>

        <button onclick="add('0')">0</button>
        <button onclick="add('.')">.</button>
        <button class="equal" onclick="hitung()">=</button>
        <button onclick="add('+')">+</button>

        <button class="clear" onclick="clearDisplay()" style="grid-column: span 4;">C</button>
    </div>
</div>

<script>
function add(value){
    document.getElementById("display").value += value;
}

function hitung(){
    let display = document.getElementById("display");
    try{
        display.value = eval(display.value);
    }catch{
        display.value = "Error";
    }
}

function clearDisplay(){
    document.getElementById("display").value = "";
}
</script>

</body>
</html>