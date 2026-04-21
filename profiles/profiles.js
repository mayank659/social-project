let postdp = document.getElementById('img');
let vid = document.querySelectorAll('#vid');
let mute = document.querySelectorAll('#maya');
let postlike = document.querySelector('#postlike');
let cross = document.querySelectorAll('.fa-xmark');
let countlike = document.querySelectorAll('.countlike');
let muter = 0;

cross.forEach((e)=>{
    e.addEventListener("click",
        ()=>{
        postlike.style.display = "none";     
        }
    )
})
countlike.forEach((e)=>{

    e.addEventListener("click",
        () => {
            postlike.style.display = "flex";
        }
    )
})

function like(e) {
    let fileName = e.src.split("/").pop();
    if (fileName == "like.svg") {
        e.src = "unlike.svg";
        console.log("like");
    }
    else if (fileName == "unlike.svg") {
        e.src = "like.svg";
        console.log("unlike");
    }
    let postid = e.getAttribute("data");
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "../likes.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
        let countSpan = document.getElementById("count" + postid);
        if (countSpan) {
            countSpan.innerHTML = this.responseText;
        } else {
            console.error("Count element not found!");
        }
    }
    xhr.send("post_id=" + postid);
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.play();
        } else {
            entry.target.pause();
        }
    });
}, {
    threshold: 0.5
});

vid.forEach(video => {
    observer.observe(video);

    mute.forEach((e) => {
        e.addEventListener("click",
            () => {

                video.muted = !video.muted;
                if (!video.muted) {
                    e.src = "https://img.icons8.com/external-tanah-basah-glyph-tanah-basah/48/external-sound-video-and-movie-tanah-basah-glyph-tanah-basah.png";
                    muter = 1;
                }
                else if (video.muted) {
                    e.src = "https://img.icons8.com/external-tanah-basah-basic-outline-tanah-basah/48/external-sound-video-and-movie-tanah-basah-basic-outline-tanah-basah.png";
                    muter = 0;
                }
            }
        )
    })

});





postdp.addEventListener("click", (e) => {
    postdp.classList.toggle('act');
    console.log("click on dp");
})

document.addEventListener("DOMContentLoaded", function () {

    let currentPost = null;
    let postd = document.getElementById("postd");
    let del = document.getElementById("delpos");
    let cancel = document.getElementById("cancel");
    document.addEventListener("click", function (event) {
        if (event.target.classList.contains("threedot")) {
            currentPost = event.target.closest(".post2");
            console.log("Selected post:", currentPost);
            postd.classList.add("active");
        }
    });

    cancel.addEventListener("click", function () {
        postd.classList.remove("active");
        currentPost = null;
    });

    del.addEventListener("click", function () {
        if (!currentPost) {
            alert("No post selected!");
            return;
        }

        let postid = currentPost.getAttribute("data-id");
        console.log("Deleting post id:", postid);

        let formData = new FormData();
        formData.append("sno", postid);

        fetch("postdel/postdel.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.text())
            .then(data => {
                console.log("Server:", data);
                if (data.trim() === "success") {
                    currentPost.remove();
                    postd.classList.remove("active");
                    currentPost = null;
                } else {
                    console.log("Something went wrong: " + data);
                }
            })
            .catch(err => console.error("Fetch error:", err));
    });

});
