/* Faili hii huangazia kiungo cha menyu kinacholingana na sehemu inayoonekana. */

const navigationLinks = [...document.querySelectorAll('.nav > .nav-link')];
const homeLink = navigationLinks[0];

if (homeLink) {
    const sectionLinks = navigationLinks.map((link) => {
        const target = new URL(link.href);

        return {
            link,
            section: target.pathname === window.location.pathname && target.hash
                ? document.getElementById(decodeURIComponent(target.hash.slice(1)))
                : null,
        };
    }).filter(({ section }) => section !== null);

    if (sectionLinks.length === 0) {
        return;
    }

    const setActiveLink = (activeLink) => {
        navigationLinks.forEach((link) => {
            const isActive = link === activeLink;
            link.classList.toggle('on', isActive);

            if (isActive) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    const updateActiveLink = () => {
        const activationLine = window.innerHeight * 0.34;
        const visibleSections = sectionLinks.filter(({ section }) => section.getBoundingClientRect().top <= activationLine);
        const activeSection = visibleSections[visibleSections.length - 1];

        setActiveLink(activeSection?.link ?? homeLink);
    };

    let animationFramePending = false;

    window.addEventListener('scroll', () => {
        if (animationFramePending) {
            return;
        }

        animationFramePending = true;

        window.requestAnimationFrame(() => {
            updateActiveLink();
            animationFramePending = false;
        });
    }, { passive: true });

    window.addEventListener('resize', updateActiveLink);
    window.addEventListener('hashchange', updateActiveLink);
    updateActiveLink();
}
