console.log('ddd');
const trash = document.getElementById("trash");

trash.addEventListener("click", () =>{
    const action = document.querySelector(".btn_action");
action.style.visibility = "visible";
const un = document.getElementById("1");
un.addEventListener("click", () =>{
    action.style.visibility = "hidden";
});

const deux = document.getElementById("2");
deux.addEventListener("click", () =>{
    console.log("fff")
    trash.closest(".project_card").remove();
    action.style.visibility = "hidden";
});
//console.log("fff")
//trash.closest(".project_card").remove();

});


const trash2 = document.getElementById("trash2");

trash2.addEventListener("click", () => {
    const action = document.querySelector(".btn_action");
    action.style.visibility = "visible";

    const un = document.getElementById("1");
    un.addEventListener("click", () => {
        action.style.visibility = "hidden";
    });

    const deux = document.getElementById("2");
    deux.addEventListener("click", () => {
        console.log("fff");
        trash2.closest(".project_card").remove();
        action.style.visibility = "hidden";
    });
});

