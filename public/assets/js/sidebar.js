document.addEventListener('DOMContentLoaded', () => {
    const currentPath = window.location.pathname;
    const sidebarLinks = document.querySelectorAll('aside nav a, aside .border-t a');

    sidebarLinks.forEach(link => {
        const href = link.getAttribute('href');

        // Normalize paths for comparison
        // Resolving relative paths like "../dashboard/index.php" against current location is tricky without a server context sometimes,
        // but we can check if the currentPath ends with the href's filename or main folder.
        // A robust way: create a temporary anchor to resolve the absolute URL.

        const tempLink = document.createElement('a');
        tempLink.href = href;

        // Compare the pathnames. 
        // We also handle the case where the link is just "index.php" and the url ends in "/"
        const linkPath = tempLink.pathname;

        // Check for exact match or if it's the index page and path ends in /
        let isActive = currentPath === linkPath;

        // Handle "root" dashboard case if necessary, e.g. /dashboard/ matches /dashboard/index.php
        if (!isActive && linkPath.endsWith('index.php')) {
            const pathWithoutIndex = linkPath.substring(0, linkPath.length - 'index.php'.length);
            if (currentPath === pathWithoutIndex) {
                isActive = true;
            }
        }

        if (isActive) {
            // Container: bg-white text-[#c4372ffd] shadow-md transform scale-105
            link.classList.add('bg-white', 'text-[#c4372ffd]', 'shadow-md', 'transform', 'scale-105');
            link.classList.remove('hover:bg-white/10', 'hover:translate-x-1', 'text-white'); // Removed text-white to let the red text take over

            // Text (span): font-bold
            const span = link.querySelector('span');
            if (span) {
                span.classList.add('font-bold');
                span.classList.remove('font-medium', 'opacity-90', 'group-hover:opacity-100');
            }

            // Icon (svg): Remove opacity classes
            const svg = link.querySelector('svg');
            if (svg) {
                svg.classList.remove('opacity-80', 'group-hover:opacity-100');
            }

        } else {
            // Ensure Inactive Classes are present (in case they were modified or we act on a previously active element in a SPA context, though this is PHP MPA)
            // Since this runs on page load, the HTML static state should be inactive by default as per our PHP change. 
            // So strictly speaking, we don't need to "remove" active classes if the HTML is unrelated, 
            // but if we had client-side navigation it would be needed. 
            // For now, we trust the PHP default state is "inactive".
        }
    });
});