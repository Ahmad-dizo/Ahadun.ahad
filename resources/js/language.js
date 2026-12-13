/* FAILI HII: Huonyesha lugha iliyochaguliwa wakati wa kuelekea kwenye route. */

// Kazi hii huangazia lugha mpya kabla route ya Laravel haijajibu.
const highlightLanguageLink = (event) => {
    const selectedLink = event.currentTarget;

    document.querySelectorAll('.lang-btn').forEach((link) => {
        const isSelected = link === selectedLink;
        link.classList.toggle('on', isSelected);

        if (isSelected) {
            link.setAttribute('aria-current', 'true');
        } else {
            link.removeAttribute('aria-current');
        }
    });
};

document.querySelectorAll('.lang-btn').forEach((link) => {
    link.addEventListener('click', highlightLanguageLink);
});
