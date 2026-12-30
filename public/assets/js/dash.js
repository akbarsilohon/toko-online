document.addEventListener('DOMContentLoaded', function(){
    const dashMain = document.getElementById('main');
    const menuToggle = document.querySelectorAll('.toggle_side');

    if (localStorage.getItem('sidebarState') === 'hidden') {
        dashMain.classList.add('hide_sidebar');
    }

    menuToggle.forEach(menu => {
        menu.addEventListener('click', function(){
            if (dashMain.classList.contains('hide_sidebar')) {
                dashMain.classList.remove('hide_sidebar');
                localStorage.setItem('sidebarState', 'visible');
            } else {
                dashMain.classList.add('hide_sidebar');
                localStorage.setItem('sidebarState', 'hidden');
            }
        });
    });

    const boxProfile = document.querySelector('.box_profile');
    const profileUser = document.querySelector('.profile_user');
    const profileAbsolute = document.querySelector('.profile_absolute');

    if (profileUser && profileAbsolute) {
        // Toggle class 'active' saat .profile_user diklik
        profileUser.addEventListener('click', function (e) {
            e.stopPropagation(); // Mencegah event klik menyebar ke document
            profileAbsolute.classList.toggle('active');
        });

        document.addEventListener('click', function (e) {
            if (!boxProfile.contains(e.target)) {
                profileAbsolute.classList.remove('active');
            }
        });
    }
});