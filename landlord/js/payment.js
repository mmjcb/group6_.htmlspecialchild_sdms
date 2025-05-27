// Live search
document.getElementById("search-input").addEventListener("keyup", function () {
    const keyword = this.value;
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "actions_student/search.php?keyword=" + encodeURIComponent(keyword), true);
    xhr.onload = function () {
        if (this.status === 200) {
            document.getElementById("student-table-body").innerHTML = this.responseText;
        }
    };
    xhr.send();
});