window.onload = function () {

    loadPage(
        'dashboard.php',
        document.querySelector('.menu-link'),
        'Dashboard'
    );

}

function loadPage(page, element, title) {

    let xhr = new XMLHttpRequest();

    xhr.onreadystatechange = function () {

        if (xhr.readyState == 4 && xhr.status == 200) {

            document.getElementById("content-area")
                .innerHTML = xhr.responseText;

        }

    }

    xhr.open("GET", "pages/" + page, true);

    xhr.send();

    document
        .querySelectorAll(".menu-link")
        .forEach(link => {

            link.classList.remove("active");

        });

    if (element) {

        element.classList.add("active");

    }

    document.getElementById("page-title")
        .innerHTML = title;

}
//model function-----
function openModal(){
    document.getElementById("courseModal").style.display = "flex";
}

function closeModal(){
    document.getElementById("courseModal").style.display = "none";
}