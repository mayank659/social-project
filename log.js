let passwords = document.getElementById('lo');
let buttons=document.getElementById('ico');

buttons.addEventListener("click",
    ()=>{
        if(passwords.type=="password"){
            buttons.classList="fa-solid fa-eye";
            buttons.style.color="red";
            passwords.type="text";
        }
        else if(passwords.type=="text"){
              buttons.classList="fa-solid fa-eye-slash";
            buttons.style.color="green";
             passwords.type="password";
        }
}
)
