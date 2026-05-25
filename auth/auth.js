function signup() {

    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    let confirm = document.getElementById("confirmPassword").value;

    if (name === "" || email === "" || password === "") {
        alert("All fields are required");
        return;
    }

    if (password !== confirm) {
        alert("Passwords do not match");
        return;
    }

    alert("Signup validation successful (Backend will be added next)");
}
function login() {

    let email = document.getElementById("loginEmail").value;
    let password = document.getElementById("loginPassword").value;

    if (email === "" || password === "") {
        alert("Please enter email and password");
        return;
    }

    alert("Login validation successful (Backend will be added next)");
}
