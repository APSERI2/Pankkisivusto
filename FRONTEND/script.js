let isMenuActive = false;

function hamburgerMenuPress() {
    if(isMenuActive) {
        document.getElementById('linkit-ham').style.display = 'none';
        isMenuActive = false;
    }

    else {
        document.getElementById('linkit-ham').style.display = 'flex';
        isMenuActive = true;
    }
}


document.getElementById('ham-button').addEventListener('click', hamburgerMenuPress);

