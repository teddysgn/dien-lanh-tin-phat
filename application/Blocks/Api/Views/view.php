<script>
document.addEventListener("DOMContentLoaded", function(event) {
    fetch('<?= api_count_view($slug) ?>')
        .then(response => {
            if (!response.ok) {
                throw new Error(response.statusText);
            }
            return response.json();
        })
        .then(data => {
            console.log(data);
        })
        .catch(error => {
            console.error(error);
        });
});
</script>