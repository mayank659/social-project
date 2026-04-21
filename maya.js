let button=document.getElementById('icons');
let password = document.getElementById('lu');
let signupbutton=document.getElementById('btn1');
let user = document.getElementById('user');
let ispass=1;
let ismobile=0;
let isuser=1;
let mobile = document.getElementById('mobile');
button.addEventListener("click",
    ()=>{
        hide();
    }
)



signupbutton.addEventListener("click",
    (e)=>{
        if(ispass==1){
                e.preventDefault();
                  document.getElementById('pass').innerHTML="Enter password";
                   document.getElementById('icons').style.top="40%";
        }
        else if(ismobile==0){
            e.preventDefault();
              document.getElementById('pas').innerHTML="Enter mobile";
               document.getElementById('icons').style.top="40%";
        }
        else if(isuser==0){
                e.preventDefault();
                 document.getElementById('pss').innerHTML="Enter valid name";
               document.getElementById('icons').style.top="42%";
        }
    }
)
user.addEventListener("keyup",
    ()=>{
        let reg=/^[A-Za-z]{4,}$/;
        if(!reg.test(user.value)){
            isuser=1;
            document.getElementById('pss').innerHTML="Enter valid name";
        }
        else{
            document.getElementById('pss').innerHTML="";
            isuser=1;
        }
    }
)

mobile.addEventListener("keyup",
    ()=>{
        let regex=/^[0-9]{10}$/;
        if(regex.test(mobile.value)){
            ismobile=1;
            document.getElementById('pas').innerHTML="";
             document.getElementById('icons').style.top="42%";
        }
        else{
             document.getElementById('pas').innerHTML="Enter valid mobile";
             document.getElementById('icons').style.top="40%";
        }
    }
)




function hide(){
     if(password.type=="password"){
            button.classList="fa-solid fa-eye";
            button.style.color="red";
            password.type="text";
        }
        else if(password.type=="text"){
              button.classList="fa-solid fa-eye-slash";
            button.style.color="green";
             password.type="password";
        }
}