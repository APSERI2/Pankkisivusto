// HamburgerMenu function & listener

let isHamMenuActive = false;

function hamburgerMenu() {
    if (isHamMenuActive) {
        document.getElementById('mobile_navbar_links').style.display = 'none';
        isHamMenuActive = false;
    }

    else {
        document.getElementById('mobile_navbar_links').style.display = 'flex';
        isHamMenuActive = true;
    }
}

document.getElementById('hamburger_menu_button').addEventListener('click', hamburgerMenu);