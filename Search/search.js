    let input=document.getElementById('input');
let main = document.getElementById('main');
let defaul = document.querySelectorAll('.hula');


input.addEventListener("keyup",
    function (){
          let value = input.value.toLowerCase().trim();
        if(value==''){
         defaul.forEach(p => p.style.display='flex');
        }
        else{
            defaul.forEach(p => {
            let name = p.textContent.toLowerCase();
            if (name.includes(value)) {
                p.style.display = 'flex';
            } else {
                p.style.display = 'none';
            }
        });
        }
        /* value=input.value;
        if(value.length>0){
        fetch("search.php?user="+value)
        .then(response=>response.text())
        .then(data =>{
            main.innerHTML=data;
        })
        }
        else {
            main.innerHTML="No user find";
        } */
    
    }
)