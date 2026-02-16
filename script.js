function validateRegister() {
    let user = document.getElementById("username").value;
    let pass = document.getElementById("password").value;

    if(user.length < 3){
        alert("username too short");
        return false;
    }

    if(pass.length < 4){
        alert("password must be at least 4 chars");
        return false;
    }

    return true;
}

function searchItems(){
    let input = document.getElementById("search").value.toLowerCase();
    let cards = document.getElementsByClassName("card");

    for(let i=0;i<cards.length;i++){
        let title = cards[i].getElementsByTagName("h3")[0].innerText.toLowerCase();
        if(title.includes(input)){
            cards[i].style.display = "block";
        } else {
            cards[i].style.display = "none";
        }
    }
}
