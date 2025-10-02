"use strict";

// Button

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.btn').forEach((item) => {

        item.addEventListener('mouseover', function () {
            item.classList.toggle('active');
        })

        item.addEventListener('mouseout', function () {
            item.classList.toggle('active');
        })
    })
})

// Alert

document.addEventListener('DOMContentLoaded', function () {
    let alerts = document.querySelectorAll('.auto-close');

    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500); // Удаляем после анимации
        }, 3000);
    });
});

// Theme

let themeBtn = document.querySelector('.theme');
let mode = 'dark';
if (!localStorage.getItem('mode')) {
    localStorage.setItem('mode', mode);
} else {
    mode = localStorage.getItem('mode');
}
if (mode === 'light') {
    document.documentElement.className = 'light';
    themeBtn.classList.remove('dark');
    themeBtn.classList.add('light');
    mode = 'light';
}
themeBtn.addEventListener('click', () => {
    if (mode == 'dark') {
        document.documentElement.className = 'light';
        themeBtn.classList.remove('dark');
        themeBtn.classList.add('light');
        mode = 'light';
    } else {
        document.documentElement.className = 'dark';
        themeBtn.classList.remove('light');
        themeBtn.classList.add('dark');
        mode = 'dark';
    }
    localStorage.setItem('mode', mode);
})

// Tabs

let tabBtns = document.querySelectorAll('.tab');
let tabTexts = document.querySelectorAll('.tab__item');

tabBtns.forEach((item, index) => {
    item.addEventListener('click', function () {
        // Убираем активный класс со всех вкладок
        document.querySelectorAll('.tab.active').forEach(tab => {
            tab.classList.remove('active');
        });

        // Убираем активный класс со всех контентов
        document.querySelectorAll('.tab__item.active').forEach(content => {
            content.classList.remove('active');
        });

        // Добавляем активный класс текущей вкладке и контенту
        item.classList.add('active');
        tabTexts[index].classList.add('active');

        // Прокручиваем к уроку
        // tabTexts[index].scrollIntoView({ behavior: 'smooth', block: 'start' });
        window.scrollTo({
            top: 300,
            behavior: 'instant'
        });
    });
});

// Burger

let burgerBtn = document.querySelector('.burger__btn');

burgerBtn.addEventListener('click', () => {

    let menu = document.querySelector('.burger__menu');

    burgerBtn.classList.toggle('active');
    menu.classList.toggle('active')

})

// slider

document.addEventListener('DOMContentLoaded', () => {
    const sliderTrack = document.querySelector('.slider-track');
    const slides = document.querySelectorAll('.card');
    const dotsContainer = document.querySelector('.dots');
    const prevBtn = document.querySelector('.arrow-prev');
    const nextBtn = document.querySelector('.arrow-next');

    let currentIndex = 0;
    let visibleSlides = 4;
    let slideWidth = slides[0]?.offsetWidth + 20; // 20px gap
    // Создаем точки
    function createDots() {
        for (let i = 0; i < Math.ceil(slides.length / visibleSlides); i++) {
            const dot = document.createElement('div');
            dot.classList.add('dot');
            dot.addEventListener('click', () => goToSlide(i));
            dotsContainer.appendChild(dot);
        }
        updateDots();
    }
    // Обновление активной точки
    function updateDots() {
        document.querySelectorAll('.dot').forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }
    // Переход к конкретному слайду
    function goToSlide(index) {
        currentIndex = index;
        const offset = -currentIndex * slideWidth * visibleSlides;
        sliderTrack.style.transform = `translateX(${offset}px)`;
        updateDots();
    }
    // Навигация
    function nextSlide() {
        if (currentIndex < Math.ceil(slides.length / visibleSlides) - 1) {
            currentIndex++;
            goToSlide(currentIndex);
        }
    }
    function prevSlide() {
        if (currentIndex > 0) {
            currentIndex--;
            goToSlide(currentIndex);
        }
    }
    // Инициализация
    if (slides.length > 0) {
        createDots();
        prevBtn.addEventListener('click', prevSlide);
        nextBtn.addEventListener('click', nextSlide);
        // Адаптация при изменении размера
        window.addEventListener('resize', () => {
            slideWidth = slides[0]?.offsetWidth + 20;
            goToSlide(currentIndex);
        });
    }
});

// Accordeon
if (document.querySelector('.accordeon')) {
    document.querySelector('.accordeon').addEventListener('click', function (event) {
        let target = event.target.closest('.accordeon__item');
        if (!target) return;

        target.classList.toggle('active');
        let p = target.querySelector('p');
        if (target.classList.contains('active')) {
            // p.style.height = p.scrollHeight + 'px';
            p.style.height = '100%';
        } else {
            p.style.height = '';
        }
    })
}



