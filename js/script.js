
const stalker = document.getElementById('mouse-stalker');
document.addEventListener('mousemove', function (e) {
    const offsetX = 25;
    const offsetY = 25;
    stalker.style.transform = 'translate(' + e.clientX + 'px, ' + e.clientY + 'px)';
});

const links = document.querySelectorAll('a');

links.forEach(link => {
    link.addEventListener('mouseenter', () => {
        stalker.classList.add('hover');
    });

    link.addEventListener('mouseleave', () => {
        stalker.classList.remove('hover');
    });
});

function isPc() {
    return window.matchMedia('(hover: hover) and (pointer: fine)').matches;
}

window.addEventListener('scroll', () => {
    const elements = document.querySelectorAll('.fade-in');
    elements.forEach(function (element) {
        const position = element.getBoundingClientRect();
        if (position.top < window.innerHeight && position.bottom >= 0) {
            element.classList.add('visible');
        } else {
            element.classList.remove('visible');
        }
    });
});