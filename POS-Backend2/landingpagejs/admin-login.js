function toggleForm(role) {
    document.getElementById('adminForm').classList.remove('active');
    document.getElementById('userForm').classList.remove('active');
    document.getElementById('adminBtn').classList.remove('active');
    document.getElementById('userBtn').classList.remove('active');
    
    if (role === 'admin') {
        document.getElementById('adminForm').classList.add('active');
        document.getElementById('adminBtn').classList.add('active');
    } else {
        document.getElementById('userForm').classList.add('active');
        document.getElementById('userBtn').classList.add('active');
    }
}

function toggleMenu() {
    const navLinks = document.querySelector(".nav-links");
    const authButtons = document.querySelector(".auth-buttons");

    navLinks.classList.toggle("show-menu");
    authButtons.classList.toggle("show-menu");
}

