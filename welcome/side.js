let profile=document.getElementById('profiles_1');
let frame=document.getElementById('myframe');
let create= document.getElementById('create');
let loader=document.getElementById('loader');
let homemain=document.getElementById('homemain');
let bars=document.getElementById('bars');
let logout=document.querySelector('.logout');
let form=document.getElementById('form');
let logot=document.querySelector('.logot');
let search=document.getElementById('search');

logot.addEventListener("click",()=>{
    form.submit();
})


search.addEventListener("click",
    ()=>{
           frame.src="/social project/Search/search.php?v=2";
    }
)


bars.addEventListener("click",
    ()=>{
            logout.classList.toggle('active');
    }
)

homemain.addEventListener("click",
    ()=>{
        frame.src="/social project/home main/home.php?v=2";
    }
)

profile.addEventListener("click",

    ()=>{
        frame.src="/social project/profiles/profiles.php?v=2";
    }
)
create.addEventListener("click",

    ()=>{
        frame.src="/social project/create/create.php?v=2";
    }
)

/* frame.onload = function(){
            loader.style.display="none";
} */

window.addEventListener("load",
    function(){
         loader.style.display="none";
    }
)