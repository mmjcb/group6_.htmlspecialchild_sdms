<script>
    function searchStudent(input) {
        if (input.length === 0) {
            document.getElementById('student-results').innerHTML = "";
            return;
        }

        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function () {
            if (this.readyState === 4 && this.status === 200) {
                document.getElementById('student-results').innerHTML = this.responseText;
            }
        };

        xhr.open("GET", "../actions_student/search.php?keyword=" + encodeURIComponent(input), true);
        xhr.send();
    }
</script>
