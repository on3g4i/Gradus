window.addEventListener('DOMContentLoaded', (event) => {
    if (localStorage.theme === "dark" || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    }
});

const buttonToggle = document.querySelector('#toggleTheme');
const icon = document.querySelector('#icon');
function setIcon() {
    if (icon.classList.contains('fa-solid')) {
        icon.classList.remove('fa-solid');
        icon.classList.add('fa-regular');
    } else {
        icon.classList.remove('fa-regular');
        icon.classList.add('fa-solid');
    }

}
buttonToggle.addEventListener('click', () => {
    console.log('clicou');
    if (document.documentElement.classList.contains('dark')) {
        setIcon();
        document.documentElement.classList.remove('dark');
        localStorage.theme = "light";
    } else {
        setIcon();
        document.documentElement.classList.add('dark');
        document.documentElement.classList.add('dark');
        localStorage.theme = "dark";
    }
});