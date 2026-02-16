let d = new Date();
date = d.getDate();
month = d.getMonth();
year = d.getFullYear();
let realMonth = "";
if(month == 0)
    realMonth = "Jan"
else if(month == 1)
    realMonth = "Feb"
else if(month = 2)
    realMonth = "March"
else if(month == 3)
    realMonth = "April"
else if(month == 4)
    realMonth = "May"
else if(month == 5)
    realMonth = "June"
else if(month == 6)
    realMonth = "July"
else if(month == 7)
    realMonth = "Aug"
else if(month == 8)
    realMonth = "Sept"
else if(month == 9)
    realMonth = "Oct"
else if(month == 10)
    realMonth = "Nov"
else if(month == 11)
    realMonth = "Dec"
else
    realMonth = "Error"
todaysdate = date + " " + realMonth + " " + year;
document.getElementById("textdate").value = todaysdate;

// //Add task
// const todolist = document.getElementById("todolist");
// const addBtn = document.getElementById("addBtn");
// const inputBox = document.getElementById("inputBox");

// function AddToDo(){
//     const textInput = inputBox.value;
//     console.log(textInput)
//     const li = document.createElement('li');
//     const p = document.createElement('p');
//     p.innerHTML = textInput;
//     li.appendChild(p);
//     todolist.appendChild(li);
//     inputBox.value = "";

//     //Complete button
//     const completeBtn = document.createElement("button");
//     completeBtn.innerText = "Completed";
//     li.appendChild(completeBtn);
//     completeBtn.style.background = "lightgreen";

//     //Delete Button
//     const deleteBtn = document.createElement("button");
//     deleteBtn.innerText = "Delete";
//     li.appendChild(deleteBtn);
// }


//SignUp User details

// let username = document.querySelector("#signname").value;
// let email = document.querySelector("#signemail").value
