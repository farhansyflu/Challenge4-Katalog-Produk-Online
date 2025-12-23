const keyword = document.getElementById("keyword");
const cardContainer = document.getElementById("card-container");
const pagination = document.getElementById("pagination");

function loadData(page = 1){
    const xhr = new XMLHttpRequest();

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
            const res = JSON.parse(xhr.responseText);
            cardContainer.innerHTML = res.data;
            pagination.innerHTML = res.pagination;
        }
    };

    xhr.open(
        "GET",
        "ajax/data.php?keyword=" + encodeURIComponent(keyword.value) + "&page=" + page,
        true
    );
    xhr.send();
}

keyword.addEventListener("keyup", function(){
    loadData(1);
});

pagination.addEventListener("click", function(e){
    if(e.target.classList.contains("link-halaman")){
        e.preventDefault();
        loadData(e.target.dataset.halaman);
    }
});

loadData();
