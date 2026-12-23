



document.getElementById('searchInput').addEventListener('keydown', function (event) {
    // Check if the pressed key is "Enter" (key code 13)
    if (event.key === 'Enter') {
        // Show the loader when "Enter" is pressed
        document.getElementById('loader').style.display = 'block';

        // Perform any additional actions (e.g., submit the form or trigger the search)
        // For demonstration purposes, this script submits the form
       
    }
});
    document.getElementById('searchInput').addEventListener('focus', function() {
        this.placeholder = " by name or condition";
    });

    document.getElementById('searchInput').addEventListener('blur', function() {
        this.placeholder = "Search";
    });
