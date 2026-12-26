document.getElementById('form').addEventListener('submit', function(event) {

    var password = document.getElementById('pw').value;
    var confirmPassword = document.getElementById('cpw').value;
    
    if (password != confirmPassword) {
        event.preventDefault();
        alert('Passwords do not match. Please try again.');
    }
});